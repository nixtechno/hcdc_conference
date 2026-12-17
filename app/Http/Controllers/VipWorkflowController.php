<?php

namespace App\Http\Controllers;

use App\Models\VipWorkflow;
use App\Models\VipWorkflowLog;
use App\Models\VipHotelBooking;
use App\Models\VipFlightDetail;
use App\Models\VipProtocolAssignment;
use App\Models\VipSetting;
use App\Models\VipTeamMemberSetting;
use App\Models\Profile;
use App\Models\Project;
use App\Models\User;
use App\Constants\VipRole;
use App\Constants\VipStatus;
use App\Services\VipWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class VipWorkflowController extends Controller
{
    protected $workflowService;

    public function __construct(VipWorkflowService $workflowService)
    {
        $this->workflowService = $workflowService;
    }

    public function index(Request $request)
    {
        $query = $this->visibleWorkflowQuery()->with(['profile', 'hotelBooking', 'flightDetails', 'concierge']);
        $statusOptions = VipStatus::all();

        if ($request->filled('status') && in_array($request->status, $statusOptions)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority_level', $request->priority);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->whereHas('profile', function ($profile) use ($search) {
                $profile->where('firstname', 'like', "%{$search}%")
                    ->orWhere('lastname', 'like', "%{$search}%")
                    ->orWhere('organisation', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('contactnumber', 'like', "%{$search}%");
            });
        }

        $statusCounts = (clone $query)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $workflows = $query->latest()->paginate(20)->appends($request->query());

        return view('vip.index', compact('workflows', 'statusOptions', 'statusCounts'));
    }

    public function dashboard()
    {
        $baseQuery = $this->visibleWorkflowQuery();
        $statusCounts = (clone $baseQuery)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'total' => (clone $baseQuery)->count(),
            'registered' => $statusCounts->get(VipStatus::REGISTERED, 0),
            'hotel_reserved' => $statusCounts->get(VipStatus::HOTEL_RESERVED, 0),
            'ready_protocol' => $statusCounts->get(VipStatus::READY_FOR_PROTOCOL_ASSIGNMENT, 0),
            'in_transit' => $statusCounts->get(VipStatus::IN_TRANSIT, 0),
            'completed' => $statusCounts->get(VipStatus::COMPLETED, 0),
        ];

        $recentWorkflows = $this->visibleWorkflowQuery()
            ->with(['profile', 'hotelBooking', 'flightDetails', 'concierge'])
            ->latest()
            ->take(8)
            ->get();

        return view('vip.dashboard', compact('stats', 'statusCounts', 'recentWorkflows'));
    }

    public function guests()
    {
        $settings = VipSetting::current();
        $projectId = session('project_id') ?: $settings->selected_project_id;
        $guestProfileTypes = array_filter($settings->guest_profile_types ?: []);

        $workflows = $this->visibleWorkflowQuery()
            ->with(['profile', 'hotelBooking', 'flightDetails', 'concierge'])
            ->latest()
            ->paginate(20);
        $statusOptions = VipStatus::all();
        $availableProfiles = Profile::query()
            ->whereDoesntHave('vipWorkflow')
            ->when($projectId, function ($query) use ($projectId) {
                $query->where('project_id', $projectId);
            })
            ->when(!empty($guestProfileTypes), function ($query) use ($guestProfileTypes) {
                $query->whereIn('type', $guestProfileTypes);
            })
            ->orderBy('firstname')
            ->orderBy('lastname')
            ->get();

        return view('vip.guests', compact('workflows', 'statusOptions', 'availableProfiles'));
    }

    public function flights()
    {
        return $this->managementPage('flights');
    }

    public function hotels()
    {
        return $this->managementPage('hotels');
    }

    public function concierge()
    {
        return $this->managementPage('concierge');
    }

    public function protocol()
    {
        return $this->managementPage('protocol');
    }

    public function notifications(Request $request)
    {
        $logsQuery = VipWorkflowLog::with(['workflow.profile', 'workflow.concierge', 'workflow.protocolAssignments.officer', 'user']);

        if ($request->filled('guest_profile_id')) {
            $logsQuery->whereHas('workflow', function ($query) use ($request) {
                $query->where('profile_id', $request->guest_profile_id);
            });
        }

        if ($request->filled('staff_user_id')) {
            $staffId = $request->staff_user_id;
            $logsQuery->where(function ($query) use ($staffId) {
                $query->where('user_id', $staffId)
                    ->orWhereHas('workflow', function ($workflow) use ($staffId) {
                        $workflow->where('assigned_concierge_id', $staffId)
                            ->orWhereHas('protocolAssignments', function ($assignment) use ($staffId) {
                                $assignment->where('user_id', $staffId);
                            });
                    });
            });
        }

        $logs = $logsQuery->latest()->paginate(30)->appends($request->query());

        $guestFilterOptions = VipWorkflow::with('profile')
            ->whereHas('profile')
            ->orderByDesc('updated_at')
            ->get()
            ->map(function ($workflow) {
                $profile = $workflow->profile;
                $name = trim(($profile->firstname ?? '') . ' ' . ($profile->lastname ?? '')) ?: 'Guest #' . $profile->id;
                $details = array_filter([$profile->organisation, $profile->email, $profile->contactnumber]);

                return [
                    'id' => (string) $profile->id,
                    'text' => $name . (!empty($details) ? ' - ' . implode(' | ', $details) : ''),
                ];
            })
            ->values();

        $staffFilterOptions = User::whereHas('roles', fn($q) => $q->whereIn('name', VipRole::appRoles()))
            ->orderBy('name')
            ->get()
            ->map(function ($user) {
                return [
                    'id' => (string) $user->id,
                    'text' => $user->name . ($user->email ? ' - ' . $user->email : ''),
                ];
            })
            ->values();

        return view('vip.notifications', compact('logs', 'guestFilterOptions', 'staffFilterOptions'));
    }

    public function movementTimeline(Request $request)
    {
        $statusOptions = $this->timelineChecklist();
        $workflowOptions = $this->visibleWorkflowQuery()
            ->with('profile')
            ->whereHas('profile')
            ->latest()
            ->get()
            ->map(function ($workflow) {
                $profile = $workflow->profile;
                $name = trim(($profile->firstname ?? '') . ' ' . ($profile->lastname ?? '')) ?: 'Guest #' . $profile->id;
                $details = array_filter([$profile->organisation, $profile->email, $profile->contactnumber]);

                return [
                    'id' => (string) $workflow->id,
                    'text' => $name . (!empty($details) ? ' - ' . implode(' | ', $details) : ''),
                ];
            })
            ->values();

        $staffFilterOptions = User::whereHas('roles', fn($q) => $q->whereIn('name', VipRole::appRoles()))
            ->orderBy('name')
            ->get()
            ->map(function ($user) {
                return [
                    'id' => (string) $user->id,
                    'text' => $user->name . ($user->email ? ' - ' . $user->email : ''),
                ];
            })
            ->values();

        $selectedWorkflow = null;
        if ($request->filled('workflow_id')) {
            $selectedWorkflow = $this->visibleWorkflowQuery()
                ->with(['profile', 'hotelBooking', 'flightDetails', 'concierge', 'protocolAssignments.officer'])
                ->find($request->workflow_id);
        }

        $timelineQuery = VipWorkflowLog::with(['workflow.profile', 'workflow.concierge', 'workflow.protocolAssignments.officer', 'user'])
            ->when($selectedWorkflow, function ($query) use ($selectedWorkflow) {
                $query->where('vip_workflow_id', $selectedWorkflow->id);
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('action', 'like', '% to ' . $request->status);
            })
            ->when($request->filled('staff_user_id'), function ($query) use ($request) {
                $staffId = $request->staff_user_id;
                $query->where(function ($inner) use ($staffId) {
                    $inner->where('user_id', $staffId)
                        ->orWhereHas('workflow', function ($workflow) use ($staffId) {
                            $workflow->where('assigned_concierge_id', $staffId)
                                ->orWhereHas('protocolAssignments', function ($assignment) use ($staffId) {
                                    $assignment->where('user_id', $staffId);
                                });
                        });
                });
            })
            ->latest();

        $timelineLogs = $timelineQuery->paginate(30)->appends($request->query());
        $movementStats = [
            'total' => (clone $timelineQuery)->count(),
            'guests' => $this->visibleWorkflowQuery()->count(),
            'steps' => count($statusOptions),
            'filtered' => $request->filled('workflow_id') || $request->filled('status') || $request->filled('staff_user_id'),
        ];

        return view('vip.movement-timeline', compact(
            'workflowOptions',
            'staffFilterOptions',
            'selectedWorkflow',
            'timelineLogs',
            'statusOptions',
            'movementStats'
        ));
    }

    public function settings()
    {
        $settings = VipSetting::current();
        $projects = Project::orderBy('name')->get();
        $selectedProjectId = session('project_id') ?: $settings->selected_project_id;
        $profileTypes = Profile::query()
            ->when($selectedProjectId, function ($query) use ($selectedProjectId) {
                $query->where('project_id', $selectedProjectId);
            })
            ->whereNotNull('type')
            ->select('type')
            ->distinct()
            ->orderBy('type')
            ->pluck('type')
            ->filter()
            ->values();
        $statusOptions = VipStatus::all();
        $timelineChecklist = $settings->timeline_checklist ?: $statusOptions;
        $appCapabilities = $this->vipAppCapabilities();
        $roles           = VipRole::appRoles();

        $teamMembers = User::whereHas('roles', fn($q) => $q->whereIn('name', $roles))
            ->with('vipTeamMemberSetting')
            ->orderBy('name')
            ->get();

        return view('vip.settings', compact(
            'settings',
            'projects',
            'selectedProjectId',
            'profileTypes',
            'statusOptions',
            'timelineChecklist',
            'appCapabilities',
            'roles',
            'teamMembers'
        ));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'selected_project_id' => 'nullable|exists:projects,id',
            'guest_profile_types' => 'nullable|array',
            'guest_profile_types.*' => 'nullable|string|max:120',
            'timeline_checklist' => 'nullable|array',
            'timeline_checklist.*' => 'nullable|string|max:190',
        ]);

        $settings = VipSetting::current();
        $settings->update([
            'selected_project_id' => $request->selected_project_id,
            'guest_profile_types' => array_values(array_filter($request->guest_profile_types ?: [])),
            'timeline_checklist' => array_values(array_filter($request->timeline_checklist ?: [])),
        ]);

        if ($request->selected_project_id) {
            session(['project_id' => $request->selected_project_id]);
        }

        return redirect()->route('vip.settings')->with('success', 'VIP settings updated.');
    }

    public function storeConciergeUser(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:190',
            'email'            => 'required|email|max:190|unique:users,email',
            'password'         => 'required|string|min:6',
            'role'             => 'required|in:' . implode(',', VipRole::appRoles()),
            'app_capabilities' => 'nullable|array',
            'app_capabilities.*' => 'nullable|string|max:120',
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

        return redirect()->route('vip.settings')->with('success', 'Team member created.');
    }

    public function updateTeamMemberAccess(Request $request, User $user)
    {
        $request->validate([
            'role'             => 'required|in:' . implode(',', VipRole::appRoles()),
            'app_capabilities' => 'nullable|array',
            'app_capabilities.*' => 'nullable|string|max:120',
        ]);

        DB::transaction(function () use ($request, $user) {
            Role::findOrCreate($request->role);
            $user->syncRoles([$request->role]);

            VipTeamMemberSetting::updateOrCreate(
                ['user_id' => $user->id],
                ['app_capabilities' => array_values(array_filter($request->app_capabilities ?: []))]
            );
        });

        return redirect()->route('vip.settings')->with('success', 'Team member access updated.');
    }

    public function show(VipWorkflow $workflow)
    {
        $workflow->load(['profile', 'hotelBooking', 'flightDetails', 'protocolAssignments.officer', 'logs.user', 'concierge']);
        $timeline = $this->workflowService->getTimeline($workflow);
        $statusOptions = $this->timelineChecklist();
        $protocolOfficers = User::whereHas('roles', fn($q) => $q->whereIn('name', [VipRole::PROTOCOL_OFFICER, VipRole::PROTOCOL_LEAD]))->orderBy('name')->get();
        $concierges       = User::whereHas('roles', fn($q) => $q->whereIn('name', [VipRole::CONCIERGE, VipRole::CONCIERGE_LEAD]))->orderBy('name')->get();

        return view('vip.show', compact('workflow', 'timeline', 'statusOptions', 'protocolOfficers', 'concierges'));
    }

    public function storeGuest(Request $request)
    {
        $request->validate([
            'profile_id' => 'required|exists:profiles,id|unique:vip_workflows,profile_id',
            'priority_level' => 'nullable|in:VIP,VVIP,Delegate',
            'status' => 'required|in:' . implode(',', VipStatus::all()),
        ], [
            'profile_id.unique' => 'This profile is already in the VIP workflow.',
        ]);

        $profile = Profile::findOrFail($request->profile_id);

        DB::transaction(function () use ($request, $profile) {
            $workflow = VipWorkflow::create([
                'profile_id'     => $profile->id,
                'status'         => $request->status,
                'priority_level' => $request->priority_level,
            ]);

            VipWorkflowLog::create([
                'vip_workflow_id' => $workflow->id,
                'user_id'         => \Auth::id(),
                'action'          => 'workflow_created',
                'details'         => ['profile_id' => $profile->id, 'status' => $request->status],
            ]);
        });

        return redirect()->back()->with('success', 'Existing profile added to VIP workflow.');
    }

    public function updateGuest(Request $request, VipWorkflow $workflow)
    {
        $request->validate([
            'title' => 'nullable|string|max:30',
            'firstname' => 'required|string|max:120',
            'lastname' => 'required|string|max:120',
            'email' => 'nullable|email|max:190',
            'organisation' => 'nullable|string|max:190',
            'position' => 'nullable|string|max:190',
            'contactnumber' => 'nullable|string|max:80',
            'location' => 'nullable|string|max:120',
            'priority_level' => 'nullable|in:VIP,VVIP,Delegate',
            'status' => 'required|in:' . implode(',', VipStatus::all()),
        ]);

        DB::transaction(function () use ($request, $workflow) {
            if ($workflow->profile) {
                $workflow->profile->update($request->only([
                    'title', 'firstname', 'lastname', 'email', 'organisation', 'position', 'contactnumber', 'location',
                ]));
            }
            $workflow->update($request->only(['status', 'priority_level']));
        });

        return redirect()->back()->with('success', 'VIP guest updated.');
    }

    public function approve(Request $request, VipWorkflow $workflow)
    {
        $request->validate([
            'priority_level' => 'required|in:VIP,VVIP,Delegate',
        ]);

        $workflow->update(['priority_level' => $request->priority_level]);
        $this->workflowService->transition($workflow, VipStatus::DIRECTOR_APPROVED, ['priority' => $request->priority_level]);

        return redirect()->back()->with('success', 'Guest approved by Director.');
    }

    public function storeHotel(Request $request, VipWorkflow $workflow)
    {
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

        return redirect()->back()->with('success', 'Hotel booking captured.');
    }

    public function storeFlight(Request $request, VipWorkflow $workflow)
    {
        $request->validate([
            'airline' => 'required|string|max:150',
            'flight_number' => 'required|string|max:80',
            'arrival_time' => 'required|date',
            'departure_time' => 'required|date|after_or_equal:arrival_time',
            'visa_status' => 'nullable|string|max:120',
        ]);

        VipFlightDetail::updateOrCreate(
            ['vip_workflow_id' => $workflow->id],
            $request->only(['airline', 'flight_number', 'arrival_time', 'departure_time', 'visa_status'])
        );

        $this->workflowService->transition($workflow, VipStatus::READY_FOR_PROTOCOL_ASSIGNMENT, $request->only(['airline', 'flight_number', 'arrival_time']));

        return redirect()->back()->with('success', 'Flight itinerary captured.');
    }

    public function assignProtocol(Request $request, VipWorkflow $workflow)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'vehicle_type' => 'nullable|string|max:120',
            'plate_number' => 'nullable|string|max:80',
            'driver_name' => 'nullable|string|max:120',
        ]);

        if (VipProtocolAssignment::where('vip_workflow_id', $workflow->id)
                ->where('user_id', $request->user_id)->exists()) {
            return redirect()->back()->withErrors(['user_id' => 'This officer is already assigned to this workflow.']);
        }

        VipProtocolAssignment::create([
            'vip_workflow_id' => $workflow->id,
            'user_id' => $request->user_id,
            'vehicle_type' => $request->vehicle_type,
            'plate_number' => $request->plate_number,
            'driver_name' => $request->driver_name,
        ]);

        $this->workflowService->transition($workflow, VipStatus::PROTOCOL_ASSIGNED, [
            'officer_id' => $request->user_id,
            'vehicle' => $request->plate_number
        ]);

        return redirect()->back()->with('success', 'Protocol assigned.');
    }

    public function assignConcierge(Request $request, VipWorkflow $workflow)
    {
        $request->validate([
            'assigned_concierge_id' => 'required|exists:users,id',
            'notes' => 'nullable|string|max:500',
            'status' => 'nullable|in:' . implode(',', VipStatus::all()),
        ]);

        $workflow->update([
            'assigned_concierge_id' => $request->assigned_concierge_id,
        ]);

        $status = $request->status ?: VipStatus::PENDING_CONCIERGE_INTAKE;
        $this->workflowService->transition($workflow, $status, [
            'concierge_id' => $request->assigned_concierge_id,
            'notes' => $request->notes,
        ]);

        return redirect()->back()->with('success', 'Concierge assigned.');
    }

    public function updateStatus(Request $request, VipWorkflow $workflow)
    {
        $statusOptions = $this->timelineChecklist();

        $request->validate([
            'status' => 'required|in:' . implode(',', $statusOptions),
            'notes' => 'nullable|string|max:500',
        ]);

        $this->workflowService->transition($workflow, $request->status, ['notes' => $request->notes]);

        return redirect()->back()->with('success', "Status updated to {$request->status}.");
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
                $q->whereHas('protocolAssignments', function ($a) use ($user) {
                    $a->where('user_id', $user->id);
                })->orWhere('status', VipStatus::READY_FOR_PROTOCOL_ASSIGNMENT);
            });
        }

        return $query;
    }

    protected function managementPage(string $module)
    {
        $workflows = $this->visibleWorkflowQuery()
            ->with(['profile', 'hotelBooking', 'flightDetails', 'concierge', 'protocolAssignments.officer'])
            ->latest()
            ->paginate(20);

        $availableWorkflows = $this->visibleWorkflowQuery()
            ->with('profile')
            ->latest()
            ->take(100)
            ->get();

        $statusOptions = $this->timelineChecklist();
        $concierges       = User::whereHas('roles', fn($q) => $q->whereIn('name', [VipRole::CONCIERGE, VipRole::CONCIERGE_LEAD]))->orderBy('name')->get();
        $protocolOfficers = User::whereHas('roles', fn($q) => $q->whereIn('name', [VipRole::PROTOCOL_OFFICER, VipRole::PROTOCOL_LEAD]))->orderBy('name')->get();

        return view('vip.management', compact(
            'module',
            'workflows',
            'availableWorkflows',
            'statusOptions',
            'concierges',
            'protocolOfficers'
        ));
    }

    protected function timelineChecklist()
    {
        $checklist = VipSetting::current()->timeline_checklist ?: VipStatus::all();

        return !empty($checklist) ? $checklist : VipStatus::all();
    }

    protected function vipAppCapabilities()
    {
        return [
            'dashboard' => 'Dashboard',
            'guest_management' => 'Guest Management',
            'flight_management' => 'Flight Management',
            'hotel_management' => 'Hotel Management',
            'concierge_management' => 'Concierge Management',
            'protocol_management' => 'Protocol Management',
            'notifications' => 'Notifications',
            'movement_updates' => 'Timeline Movement Updates',
            'settings' => 'Settings',
        ];
    }
}
