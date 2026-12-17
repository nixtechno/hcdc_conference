<?php

namespace App\Http\Controllers\API;

use App\Constants\VipRole;
use App\Constants\VipStatus;
use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\User;
use App\Models\VipFlightDetail;
use App\Models\VipHotelBooking;
use App\Models\VipProtocolAssignment;
use App\Models\VipPushToken;
use App\Models\VipSetting;
use App\Models\VipTeamMemberSetting;
use App\Models\VipWorkflow;
use App\Models\VipWorkflowLog;
use App\Services\VipNotificationService;
use App\Services\VipWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class VipWorkflowApiController extends Controller
{
    protected $workflowService;
    protected $notificationService;

    public function __construct(VipWorkflowService $workflowService, VipNotificationService $notificationService)
    {
        $this->workflowService     = $workflowService;
        $this->notificationService = $notificationService;
        $this->middleware('auth:sanctum')->except(['login']);
    }

    // ─── Auth ──────────────────────────────────────────────────────────────────

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['message' => 'Invalid credentials.'], 401);
        }

        $user  = Auth::user();
        $roles = $user->getRoleNames();

        $token = $user->createToken('vip-app')->plainTextToken;
        $teamSetting = VipTeamMemberSetting::where('user_id', $user->id)->first();

        return response()->json([
            'token' => $token,
            'user'  => [
                'id'               => $user->id,
                'name'             => $user->name,
                'email'            => $user->email,
                'roles'            => $roles->values(),
                'app_capabilities' => $teamSetting?->app_capabilities ?? [],
                'is_team_lead'     => $teamSetting?->is_team_lead ?? false,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out.']);
    }

    public function me(Request $request)
    {
        $user        = $request->user();
        $teamSetting = VipTeamMemberSetting::where('user_id', $user->id)->first();

        return response()->json([
            'id'               => $user->id,
            'name'             => $user->name,
            'email'            => $user->email,
            'roles'            => $user->getRoleNames()->values(),
            'app_capabilities' => $teamSetting?->app_capabilities ?? [],
            'is_team_lead'     => $teamSetting?->is_team_lead ?? false,
        ]);
    }

    // ─── Dashboard ─────────────────────────────────────────────────────────────

    public function dashboard()
    {
        $baseQuery    = $this->visibleWorkflowQuery();
        $statusCounts = (clone $baseQuery)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'total'          => (clone $baseQuery)->count(),
            'registered'     => $statusCounts->get(VipStatus::REGISTERED, 0),
            'hotel_reserved' => $statusCounts->get(VipStatus::HOTEL_RESERVED, 0),
            'ready_protocol' => $statusCounts->get(VipStatus::READY_FOR_PROTOCOL_ASSIGNMENT, 0),
            'in_transit'     => $statusCounts->get(VipStatus::IN_TRANSIT, 0),
            'completed'      => $statusCounts->get(VipStatus::COMPLETED, 0),
        ];

        $recentWorkflows = $this->visibleWorkflowQuery()
            ->with(['profile', 'hotelBooking', 'flightDetails', 'concierge'])
            ->latest()
            ->take(8)
            ->get()
            ->map(fn($w) => $this->formatWorkflow($w));

        return response()->json([
            'stats'            => $stats,
            'status_counts'    => $statusCounts,
            'recent_workflows' => $recentWorkflows,
        ]);
    }

    // ─── Workflows ─────────────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $query         = $this->visibleWorkflowQuery()->with(['profile', 'hotelBooking', 'flightDetails', 'concierge']);
        $statusOptions = $this->timelineChecklist();

        if ($request->filled('status') && in_array($request->status, $statusOptions)) {
            $query->where('status', $request->status);
        }
        if ($request->filled('priority')) {
            $query->where('priority_level', $request->priority);
        }
        if ($request->filled('q')) {
            $search = $request->q;
            $query->whereHas('profile', function ($q) use ($search) {
                $q->where('firstname', 'like', "%{$search}%")
                    ->orWhere('lastname', 'like', "%{$search}%")
                    ->orWhere('organisation', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('contactnumber', 'like', "%{$search}%");
            });
        }

        $workflows = $query->latest()->paginate(20);

        return response()->json([
            'data'          => $workflows->map(fn($w) => $this->formatWorkflow($w)),
            'total'         => $workflows->total(),
            'current_page'  => $workflows->currentPage(),
            'last_page'     => $workflows->lastPage(),
            'status_options' => $statusOptions,
        ]);
    }

    public function show(VipWorkflow $workflow)
    {
        $this->authorizeWorkflowVisibility($workflow);
        $workflow->load(['profile', 'hotelBooking', 'flightDetails', 'protocolAssignments.officer', 'concierge']);

        // Load timeline logs with user eager-loaded and sorted chronologically
        $timeline = $workflow->logs()->with('user')->orderBy('created_at', 'asc')->get();

        $protocolOfficers  = User::whereHas('roles', fn($q) => $q->whereIn('name', [VipRole::PROTOCOL_OFFICER, VipRole::PROTOCOL_LEAD]))->orderBy('name')->get(['id', 'name', 'email']);
        $concierges        = User::whereHas('roles', fn($q) => $q->whereIn('name', [VipRole::CONCIERGE, VipRole::CONCIERGE_LEAD]))->orderBy('name')->get(['id', 'name', 'email']);

        // Derive guest name once from the already-loaded profile
        $profile   = $workflow->profile;
        $guestName = $profile
            ? trim(($profile->firstname ?? '') . ' ' . ($profile->lastname ?? ''))
            : null;

        return response()->json([
            'workflow'          => $this->formatWorkflow($workflow),
            'timeline'          => $timeline->map(fn($l) => $this->formatLogForDetail($l, $guestName)),
            'protocol_officers' => $protocolOfficers,
            'concierges'        => $concierges,
        ]);
    }

    protected function formatLogForDetail(VipWorkflowLog $l, ?string $guestName): array
    {
        return [
            'id'          => $l->id,
            'action'      => $l->action,
            'details'     => $l->details,
            'created_at'  => $l->created_at,
            'user'        => $l->user ? ['id' => $l->user->id, 'name' => $l->user->name] : null,
            'workflow_id' => $l->vip_workflow_id,
            'guest_name'  => $guestName,
        ];
    }

    // ─── Guest Actions ─────────────────────────────────────────────────────────

    public function storeGuest(Request $request)
    {
        $request->validate([
            'profile_id'    => 'required|exists:profiles,id|unique:vip_workflows,profile_id',
            'priority_level' => 'nullable|in:VIP,VVIP,Delegate',
            'status'        => 'required|in:' . implode(',', VipStatus::all()),
        ], ['profile_id.unique' => 'This profile is already in the VIP workflow.']);

        $profile = Profile::findOrFail($request->profile_id);
        $workflow = DB::transaction(function () use ($request, $profile) {
            $wf = VipWorkflow::create([
                'profile_id'     => $profile->id,
                'status'         => $request->status,
                'priority_level' => $request->priority_level,
            ]);
            VipWorkflowLog::create([
                'vip_workflow_id' => $wf->id,
                'user_id'         => Auth::id(),
                'action'          => 'workflow_created',
                'details'         => ['profile_id' => $profile->id, 'status' => $request->status],
            ]);
            return $wf;
        });

        $guestName = trim("{$profile->firstname} {$profile->lastname}");
        $this->notificationService->notifyAll(
            'New VIP Guest Added',
            "{$guestName} has been added to the workflow.",
            ['type' => 'new_guest', 'workflow_id' => (string) $workflow->id]
        );

        return response()->json(['workflow' => $this->formatWorkflow($workflow->load(['profile', 'hotelBooking', 'flightDetails', 'protocolAssignments.officer', 'concierge'])), 'message' => 'Guest added.'], 201);
    }

    public function updateGuest(Request $request, VipWorkflow $workflow)
    {
        $this->authorizeWorkflowVisibility($workflow);
        $request->validate([
            'title'          => 'nullable|string|max:30',
            'firstname'      => 'required|string|max:120',
            'lastname'       => 'required|string|max:120',
            'email'          => 'nullable|email|max:190',
            'organisation'   => 'nullable|string|max:190',
            'position'       => 'nullable|string|max:190',
            'contactnumber'  => 'nullable|string|max:80',
            'location'       => 'nullable|string|max:120',
            'priority_level' => 'nullable|in:VIP,VVIP,Delegate',
            'status'         => 'required|in:' . implode(',', VipStatus::all()),
        ]);

        DB::transaction(function () use ($request, $workflow) {
            if ($workflow->profile) {
                $workflow->profile->update($request->only(['title', 'firstname', 'lastname', 'email', 'organisation', 'position', 'contactnumber', 'location']));
            }
            $workflow->update($request->only(['status', 'priority_level']));
        });

        return response()->json(['message' => 'Guest updated.', 'workflow' => $this->formatWorkflow($workflow->fresh(['profile', 'hotelBooking', 'flightDetails', 'protocolAssignments.officer', 'concierge']))]);
    }

    public function approve(Request $request, VipWorkflow $workflow)
    {
        $this->authorizeWorkflowVisibility($workflow);
        $request->validate(['priority_level' => 'required|in:VIP,VVIP,Delegate']);
        $workflow->update(['priority_level' => $request->priority_level]);
        $this->workflowService->transition($workflow, VipStatus::DIRECTOR_APPROVED, ['priority' => $request->priority_level]);

        return response()->json(['message' => 'Guest approved.', 'workflow' => $this->formatWorkflow($workflow->fresh(['profile', 'hotelBooking', 'flightDetails', 'protocolAssignments.officer', 'concierge']))]);
    }

    // ─── Hotel ─────────────────────────────────────────────────────────────────

    public function storeHotel(Request $request, VipWorkflow $workflow)
    {
        $this->authorizeWorkflowVisibility($workflow);
        $request->validate([
            'hotel_name'  => 'required|string|max:150',
            'address'     => 'required|string|max:500',
            'latitude'    => 'nullable|numeric',
            'longitude'   => 'nullable|numeric',
            'room_details' => 'nullable|string|max:255',
            'meal_plan'   => 'nullable|in:Just Sleep,Sleep and Breakfast,Open',
        ]);

        VipHotelBooking::updateOrCreate(
            ['vip_workflow_id' => $workflow->id],
            $request->only(['hotel_name', 'address', 'latitude', 'longitude', 'room_details', 'meal_plan'])
        );
        $this->workflowService->transition($workflow, VipStatus::HOTEL_RESERVED, $request->only(['hotel_name', 'room_details']));

        return response()->json(['message' => 'Hotel booking saved.', 'workflow' => $this->formatWorkflow($workflow->fresh(['profile', 'hotelBooking', 'flightDetails', 'protocolAssignments.officer', 'concierge']))]);
    }

    // ─── Flight ────────────────────────────────────────────────────────────────

    public function storeFlight(Request $request, VipWorkflow $workflow)
    {
        $this->authorizeWorkflowVisibility($workflow);
        $request->validate([
            'airline'        => 'required|string|max:150',
            'flight_number'  => 'required|string|max:80',
            'arrival_time'   => 'required|date',
            'departure_time' => 'nullable|date',
            'visa_status'    => 'nullable|string|max:120',
            'immigration_notes' => 'nullable|string|max:500',
            'transport_notes'   => 'nullable|string|max:500',
        ]);

        VipFlightDetail::updateOrCreate(
            ['vip_workflow_id' => $workflow->id],
            $request->only(['airline', 'flight_number', 'arrival_time', 'departure_time', 'visa_status', 'immigration_notes', 'transport_notes'])
        );
        $this->workflowService->transition($workflow, VipStatus::READY_FOR_PROTOCOL_ASSIGNMENT, $request->only(['airline', 'flight_number', 'arrival_time']));

        return response()->json(['message' => 'Flight itinerary saved.', 'workflow' => $this->formatWorkflow($workflow->fresh(['profile', 'hotelBooking', 'flightDetails', 'protocolAssignments.officer', 'concierge']))]);
    }

    // ─── Protocol ──────────────────────────────────────────────────────────────

    public function assignProtocol(Request $request, VipWorkflow $workflow)
    {
        $this->authorizeWorkflowVisibility($workflow);
        $request->validate([
            'user_id'      => 'required|exists:users,id',
            'vehicle_type' => 'nullable|string|max:120',
            'plate_number' => 'nullable|string|max:80',
            'driver_name'  => 'nullable|string|max:120',
        ]);

        if (VipProtocolAssignment::where('vip_workflow_id', $workflow->id)
                ->where('user_id', $request->user_id)->exists()) {
            throw new \Exception('This officer is already assigned to this workflow.');
        }

        VipProtocolAssignment::create([
            'vip_workflow_id' => $workflow->id,
            'user_id'         => $request->user_id,
            'vehicle_type'    => $request->vehicle_type,
            'plate_number'    => $request->plate_number,
            'driver_name'     => $request->driver_name,
        ]);
        $this->workflowService->transition($workflow, VipStatus::PROTOCOL_ASSIGNED, [
            'officer_id' => $request->user_id,
            'vehicle'    => $request->plate_number,
        ]);

        return response()->json(['message' => 'Protocol assigned.', 'workflow' => $this->formatWorkflow($workflow->fresh(['profile', 'hotelBooking', 'flightDetails', 'protocolAssignments.officer', 'concierge']))]);
    }

    // ─── Concierge ─────────────────────────────────────────────────────────────

    public function assignConcierge(Request $request, VipWorkflow $workflow)
    {
        $this->authorizeWorkflowVisibility($workflow);
        $request->validate([
            'assigned_concierge_id' => 'required|exists:users,id',
            'notes'  => 'nullable|string|max:500',
            'status' => 'nullable|in:' . implode(',', VipStatus::all()),
        ]);

        $workflow->update(['assigned_concierge_id' => $request->assigned_concierge_id]);
        $status = $request->status ?: VipStatus::PENDING_CONCIERGE_INTAKE;
        $this->workflowService->transition($workflow, $status, [
            'concierge_id' => $request->assigned_concierge_id,
            'notes'        => $request->notes,
        ]);

        $guestName = trim(($workflow->profile->firstname ?? '') . ' ' . ($workflow->profile->lastname ?? ''));
        $this->notificationService->notifyUser(
            $request->assigned_concierge_id,
            'Concierge Assignment',
            "You have been assigned to {$guestName}.",
            ['type' => 'concierge_assigned', 'workflow_id' => (string) $workflow->id]
        );

        return response()->json(['message' => 'Concierge assigned.', 'workflow' => $this->formatWorkflow($workflow->fresh(['profile', 'hotelBooking', 'flightDetails', 'protocolAssignments.officer', 'concierge']))]);
    }

    // ─── Status Update ─────────────────────────────────────────────────────────

    public function updateStatus(Request $request, VipWorkflow $workflow)
    {
        $this->authorizeWorkflowVisibility($workflow);
        $request->validate([
            'status' => 'required|in:' . implode(',', VipStatus::all()),
            'notes'  => 'nullable|string|max:500',
        ]);

        $this->workflowService->transition($workflow, $request->status, ['notes' => $request->notes]);

        $guestName = trim(($workflow->profile->firstname ?? '') . ' ' . ($workflow->profile->lastname ?? ''));
        $this->notificationService->notifyRoles(
            ['Admin', 'Director'],
            'Workflow Status Updated',
            "{$guestName}: {$request->status}",
            ['type' => 'status_update', 'workflow_id' => (string) $workflow->id, 'status' => $request->status]
        );

        return response()->json(['message' => "Status updated to {$request->status}.", 'workflow' => $this->formatWorkflow($workflow->fresh(['profile', 'hotelBooking', 'flightDetails', 'protocolAssignments.officer', 'concierge']))]);
    }

    // ─── Notifications / Logs ──────────────────────────────────────────────────

    public function notifications(Request $request)
    {
        $logsQuery = VipWorkflowLog::with(['workflow.profile', 'user']);

        if ($request->filled('guest_profile_id')) {
            $logsQuery->whereHas('workflow', fn($q) => $q->where('profile_id', $request->guest_profile_id));
        }
        if ($request->filled('staff_user_id')) {
            $staffId = $request->staff_user_id;
            $logsQuery->where(function ($q) use ($staffId) {
                $q->where('user_id', $staffId)
                    ->orWhereHas('workflow', fn($w) => $w->where('assigned_concierge_id', $staffId)
                        ->orWhereHas('protocolAssignments', fn($a) => $a->where('user_id', $staffId)));
            });
        }

        $logs = $logsQuery->latest()->paginate(30);

        return response()->json([
            'data'         => $logs->map(fn($l) => $this->formatLog($l)),
            'total'        => $logs->total(),
            'current_page' => $logs->currentPage(),
            'last_page'    => $logs->lastPage(),
        ]);
    }

    public function movementTimeline(Request $request)
    {
        $timelineQuery = VipWorkflowLog::with(['workflow.profile', 'user']);

        if ($request->filled('workflow_id')) {
            $timelineQuery->where('vip_workflow_id', $request->workflow_id);
        }
        if ($request->filled('status')) {
            $timelineQuery->where('action', 'like', '% to ' . $request->status);
        }
        if ($request->filled('staff_user_id')) {
            $staffId = $request->staff_user_id;
            $timelineQuery->where(function ($q) use ($staffId) {
                $q->where('user_id', $staffId)
                    ->orWhereHas('workflow', fn($w) => $w->where('assigned_concierge_id', $staffId)
                        ->orWhereHas('protocolAssignments', fn($a) => $a->where('user_id', $staffId)));
            });
        }

        $logs = $timelineQuery->latest()->paginate(30);

        return response()->json([
            'data'           => $logs->map(fn($l) => $this->formatLog($l)),
            'total'          => $logs->total(),
            'current_page'   => $logs->currentPage(),
            'last_page'      => $logs->lastPage(),
            'status_options' => $this->timelineChecklist(),
        ]);
    }

    // ─── Settings ──────────────────────────────────────────────────────────────

    public function settings()
    {
        $settings    = VipSetting::current();
        $teamMembers = User::whereHas('roles', fn($q) => $q->whereIn('name', VipRole::appRoles()))
            ->with('vipTeamMemberSetting')
            ->orderBy('name')
            ->get()
            ->map(fn($u) => [
                'id'               => $u->id,
                'name'             => $u->name,
                'email'            => $u->email,
                'roles'            => $u->getRoleNames()->values(),
                'is_team_lead'     => $u->vipTeamMemberSetting?->is_team_lead ?? false,
                'app_capabilities' => $u->vipTeamMemberSetting?->app_capabilities ?? [],
            ]);

        return response()->json([
            'settings'          => $settings,
            'team_members'      => $teamMembers,
            'app_capabilities'  => $this->vipAppCapabilities(),
            'status_options'    => VipStatus::all(),
            'timeline_checklist' => $settings->timeline_checklist ?: VipStatus::all(),
        ]);
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'selected_project_id'  => 'nullable|exists:projects,id',
            'guest_profile_types'  => 'nullable|array',
            'guest_profile_types.*' => 'nullable|string|max:120',
            'timeline_checklist'   => 'nullable|array',
            'timeline_checklist.*' => 'nullable|string|max:190',
        ]);

        $settings = VipSetting::current();
        $settings->update([
            'selected_project_id' => $request->selected_project_id,
            'guest_profile_types' => array_values(array_filter($request->guest_profile_types ?: [])),
            'timeline_checklist'  => array_values(array_filter($request->timeline_checklist ?: [])),
        ]);

        return response()->json(['message' => 'Settings updated.', 'settings' => $settings]);
    }

    public function storeTeamMember(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:190',
            'email'            => 'required|email|max:190|unique:users,email',
            'password'         => 'required|string|min:6',
            'role'             => 'required|in:' . implode(',', VipRole::appRoles()),
            'app_capabilities' => 'nullable|array',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
            ]);
            Role::findOrCreate($request->role);
            $user->assignRole($request->role);
            VipTeamMemberSetting::updateOrCreate(
                ['user_id' => $user->id],
                ['app_capabilities' => array_values(array_filter($request->app_capabilities ?: []))]
            );
        });

        return response()->json(['message' => 'Team member created.'], 201);
    }

    public function updateTeamMember(Request $request, User $user)
    {
        $request->validate([
            'role'             => 'required|in:' . implode(',', VipRole::appRoles()),
            'app_capabilities' => 'nullable|array',
        ]);

        DB::transaction(function () use ($request, $user) {
            Role::findOrCreate($request->role);
            $user->syncRoles([$request->role]);
            VipTeamMemberSetting::updateOrCreate(
                ['user_id' => $user->id],
                ['app_capabilities' => array_values(array_filter($request->app_capabilities ?: []))]
            );
        });

        return response()->json(['message' => 'Team member updated.']);
    }

    // ─── Push Token ────────────────────────────────────────────────────────────

    public function storePushToken(Request $request)
    {
        $request->validate([
            'fcm_token'   => 'required|string|max:512',
            'device_type' => 'nullable|in:android,ios',
        ]);

        VipPushToken::updateOrCreate(
            ['user_id' => $request->user()->id, 'fcm_token' => $request->fcm_token],
            ['device_type' => $request->device_type]
        );

        return response()->json(['message' => 'Push token registered.']);
    }

    // ─── Available Profiles (for guest picker) ─────────────────────────────────

    public function availableProfiles(Request $request)
    {
        $settings      = VipSetting::current();
        $projectId     = $settings->selected_project_id;
        $profileTypes  = array_filter($settings->guest_profile_types ?: []);

        $profiles = Profile::whereDoesntHave('vipWorkflow')
            ->when($projectId, fn($q) => $q->where('project_id', $projectId))
            ->when(!empty($profileTypes), fn($q) => $q->whereIn('type', $profileTypes))
            ->when($request->filled('q'), function ($q) use ($request) {
                $s = $request->q;
                $q->where(fn($inner) => $inner->where('firstname', 'like', "%{$s}%")
                    ->orWhere('lastname', 'like', "%{$s}%")
                    ->orWhere('email', 'like', "%{$s}%")
                    ->orWhere('organisation', 'like', "%{$s}%"));
            })
            ->orderBy('firstname')
            ->limit(50)
            ->get(['id', 'firstname', 'lastname', 'email', 'organisation', 'type', 'contactnumber']);

        return response()->json($profiles);
    }

    // ─── Helpers ───────────────────────────────────────────────────────────────

    protected function formatWorkflow(VipWorkflow $w): array
    {
        $profile = $w->relationLoaded('profile') ? $w->profile : null;
        return [
            'id'             => $w->id,
            'status'         => $w->status,
            'priority_level' => $w->priority_level,
            'created_at'     => $w->created_at,
            'updated_at'     => $w->updated_at,
            'profile'        => $profile ? [
                'id'           => $profile->id,
                'title'        => $profile->title,
                'firstname'    => $profile->firstname,
                'lastname'     => $profile->lastname,
                'email'        => $profile->email,
                'organisation' => $profile->organisation,
                'position'     => $profile->position,
                'contactnumber' => $profile->contactnumber,
                'location'     => $profile->location,
                'type'         => $profile->type,
                'photo'        => $profile->photo ?? null,
            ] : null,
            'hotel_booking'  => $w->relationLoaded('hotelBooking') ? $w->hotelBooking : null,
            'flight_details' => $w->relationLoaded('flightDetails') ? $w->flightDetails : null,
            'concierge'      => $w->relationLoaded('concierge') && $w->concierge ? [
                'id'    => $w->concierge->id,
                'name'  => $w->concierge->name,
                'email' => $w->concierge->email,
            ] : null,
            'protocol_assignments' => $w->relationLoaded('protocolAssignments')
                ? $w->protocolAssignments->map(fn($a) => [
                    'id'           => $a->id,
                    'vehicle_type' => $a->vehicle_type,
                    'plate_number' => $a->plate_number,
                    'driver_name'  => $a->driver_name,
                    'officer'      => $a->officer ? ['id' => $a->officer->id, 'name' => $a->officer->name] : null,
                ])
                : [],
        ];
    }

    protected function formatLog(VipWorkflowLog $l): array
    {
        $profile = $l->workflow?->profile;
        $guestName = $profile
            ? trim(($profile->firstname ?? '') . ' ' . ($profile->lastname ?? ''))
            : null;

        return [
            'id'          => $l->id,
            'action'      => $l->action,
            'details'     => $l->details,
            'created_at'  => $l->created_at,
            'user'        => $l->user ? ['id' => $l->user->id, 'name' => $l->user->name] : null,
            'workflow_id' => $l->vip_workflow_id,
            'guest_name'  => $guestName,
        ];
    }

    protected function visibleWorkflowQuery()
    {
        $user  = Auth::user();
        $query = VipWorkflow::query();

        if ($user->hasAnyRole([VipRole::ADMIN, VipRole::DIRECTOR])) {
            return $query;
        }
        if ($user->hasRole(VipRole::HOTEL_OFFICER)) {
            return $query->whereIn('status', [
                VipStatus::DIRECTOR_APPROVED,
                VipStatus::PENDING_HOTEL_BOOKING,
                VipStatus::HOTEL_RESERVED,
            ]);
        }
        if ($user->hasAnyRole([VipRole::CONCIERGE, VipRole::CONCIERGE_LEAD])) {
            return $query->where(function ($q) use ($user) {
                $q->where('assigned_concierge_id', $user->id)
                    ->orWhereIn('status', [
                        VipStatus::HOTEL_RESERVED,
                        VipStatus::PENDING_CONCIERGE_INTAKE,
                        VipStatus::CONCIERGE_PROCESSING,
                    ]);
            });
        }
        if ($user->hasAnyRole([VipRole::PROTOCOL_OFFICER, VipRole::PROTOCOL_LEAD])) {
            return $query->where(function ($q) use ($user) {
                $q->whereHas('protocolAssignments', fn($a) => $a->where('user_id', $user->id))
                    ->orWhere('status', VipStatus::READY_FOR_PROTOCOL_ASSIGNMENT);
            });
        }

        return $query;
    }

    protected function authorizeWorkflowVisibility(VipWorkflow $workflow): void
    {
        $ids = $this->visibleWorkflowQuery()->pluck('id');
        if (!$ids->contains($workflow->id)) {
            abort(403, 'Access denied.');
        }
    }

    protected function timelineChecklist(): array
    {
        $checklist = VipSetting::current()->timeline_checklist ?: VipStatus::all();
        return !empty($checklist) ? $checklist : VipStatus::all();
    }

    protected function vipAppCapabilities(): array
    {
        return [
            'dashboard'            => 'Dashboard',
            'guest_management'     => 'Guest Management',
            'flight_management'    => 'Flight Management',
            'hotel_management'     => 'Hotel Management',
            'concierge_management' => 'Concierge Management',
            'protocol_management'  => 'Protocol Management',
            'notifications'        => 'Notifications',
            'movement_updates'     => 'Timeline Movement Updates',
            'settings'             => 'Settings',
        ];
    }
}
