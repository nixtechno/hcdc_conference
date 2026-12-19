@extends('host.layout', ['active' => 'invites'])

@section('title', 'Invitations')

{{-- Invitations: the same invitations as bcommz's Invitations menu (Host\InvitationController).
     Filter, search, create one, bulk upload, email or resend, print the letter, copy the code. --}}

@php
  $types = \App\Models\Invite::TYPES;
  $statusLabel = ['not_sent' => 'Not sent', 'emailed' => 'Emailed', 'registered' => 'Registered'];
  $stateOf = fn ($i) => $i->registered_at ? 'registered' : ($i->emailed_at ? 'emailed' : 'not_sent');
  $whenOf = fn ($i) => $i->registered_at ? 'Registered '.$i->registered_at->format('j M') : ($i->emailed_at ? 'Emailed '.$i->emailed_at->format('j M').($i->sent_to ? ' to '.$i->sent_to : '') : 'Created '.$i->created_at->format('j M'));
  $filterUrl = fn ($changes) => route('host.invites', array_filter(array_merge(['status' => $status === 'all' ? null : $status, 'type' => $type ?: null, 'q' => $q ?: null], $changes)));
  $icon = fn ($d) => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="'.$d.'"/></svg>';
  $mail = $icon('M4 6h16v12H4zM4 7l8 6 8-6');
  $filtered = $status !== 'all' || $type || $q;
@endphp

@section('content')
  <div class="host-head">
    <div>
      <h1>Invitations</h1>
      <p>Each invitation carries a code the guest uses to register. The pass type decides their badge.</p>
    </div>
    <div class="host-actions">
      <button class="button-ghost" type="button" data-open="bulk-drawer">{!! $icon('M12 16V4m-5 5 5-5 5 5M5 20h14') !!}Bulk upload</button>
      <button class="button-gold" type="button" data-open="new-drawer"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>New invitation</button>
    </div>
  </div>

  <section class="host-card" aria-label="Invitations list" data-invites>
    <div class="host-card-bar">
      <nav class="host-seg" aria-label="Filter by status">
        <a href="{{ $filterUrl(['status' => null]) }}" @if ($status === 'all') aria-current="true" @endif>All <span>{{ $counts['all'] }}</span></a>
        @foreach ($statusLabel as $key => $label)
          <a href="{{ $filterUrl(['status' => $key]) }}" @if ($status === $key) aria-current="true" @endif>{{ $label }} <span>{{ $counts[$key] }}</span></a>
        @endforeach
      </nav>
      <form class="host-actions" method="GET" action="{{ route('host.invites') }}" role="search" data-filters>
        @if ($status !== 'all')<input type="hidden" name="status" value="{{ $status }}">@endif
        <label class="host-search" style="width: 280px">
          <span class="visually-hidden">Search invitations</span>
          {!! $icon('M11 18a7 7 0 1 1 0-14 7 7 0 0 1 0 14zm9 2-4.3-4.3') !!}
          <input type="search" name="q" value="{{ $q }}" placeholder="Search name, email or code" data-search>
        </label>
        <label><span class="visually-hidden">Pass type</span>
          <select class="host-select" name="type" data-type>
            <option value="">All pass types</option>
            @foreach ($types as $t)<option @if ($type === $t) selected @endif>{{ $t }}</option>@endforeach
          </select>
        </label>
        <noscript><button class="host-small" type="submit">Filter</button></noscript>
      </form>
    </div>

    <div class="host-table-wrap">
      <table class="host-table">
        <thead>
          <tr><th scope="col">Code</th><th scope="col">Guest</th><th scope="col">Pass type</th><th scope="col">Status</th><th scope="col"><span class="visually-hidden">Actions</span></th></tr>
        </thead>
        <tbody data-rows>
          @forelse ($invites as $invite)
            @php $st = $stateOf($invite); @endphp
            <tr data-row data-status="{{ $st }}">
              <td class="host-code">{{ $invite->code }}</td>
              <td class="host-who"><strong>{{ $invite->full_name }}</strong><span>{{ $invite->email }}@if ($invite->organisation) · {{ $invite->organisation }}@endif</span></td>
              <td><span class="pill is-type">{{ $invite->type }}</span>@if (count($invite->people) > 1)<div class="host-when" title="{{ collect($invite->people)->map(fn ($p) => trim($p['firstname'].' '.$p['lastname']).' ('.$p['type'].')')->implode(', ') }}">{{ count($invite->people) }} people · {{ $invite->pass_summary }}</div>@endif</td>
              <td><span class="pill is-{{ $st }}" data-pill>{{ $statusLabel[$st] }}</span><div class="host-when" data-when>{{ $whenOf($invite) }}</div></td>
              <td class="is-actions">
                <div class="row-actions">
                  @if ($st !== 'registered')
                    <button class="host-small" type="button" data-send="{{ route('host.invites.send', $invite) }}" data-code="{{ $invite->code }}" data-email="{{ $invite->sent_to ?: $invite->email }}" data-people="{{ count($invite->people) > 1 ? count($invite->people).' people: '.collect($invite->people)->map(fn ($p) => trim($p['firstname'].' '.$p['lastname']))->implode(', ') : $invite->full_name }}">{!! $mail !!}{{ $st === 'emailed' ? 'Resend' : 'Email' }}</button>
                  @endif
                  <a class="host-small" href="{{ route('invites.letter', $invite) }}" target="_blank" rel="noopener">{!! $icon('M7 9V4h10v5M7 17H5v-6h14v6h-2M7 14h10v6H7z') !!}Print</a>
                  <button class="host-icon-btn" type="button" data-copy="{{ $invite->code }}" aria-label="Copy code {{ $invite->code }}" title="Copy code">{!! $icon('M9 9h10v10H9zM5 15V5h10') !!}</button>
                </div>
              </td>
            </tr>
          @empty
            <tr><td class="host-empty" colspan="5">
              @if ($filtered)
                No invitations match that. <a href="{{ route('host.invites') }}">Show all invitations</a>
              @else
                No invitations yet. Use <b>New invitation</b> or <b>Bulk upload</b> to add guests.
              @endif
            </td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="host-card-foot">
      <span>@if ($invites->total()) Showing {{ $invites->firstItem() }}–{{ $invites->lastItem() }} of {{ $invites->total() }} @else Showing 0 @endif {{ \Illuminate\Support\Str::plural('invitation', $invites->total()) }}</span>
      @if ($invites->hasPages())
        <nav class="host-pager" aria-label="Pages">
          @if ($invites->onFirstPage())<span aria-disabled="true">Previous</span>@else<a href="{{ $invites->previousPageUrl() }}" rel="prev">Previous</a>@endif
          <span>Page {{ $invites->currentPage() }} of {{ $invites->lastPage() }}</span>
          @if ($invites->hasMorePages())<a href="{{ $invites->nextPageUrl() }}" rel="next">Next</a>@else<span aria-disabled="true">Next</span>@endif
        </nav>
      @endif
    </div>
  </section>

  {{-- New invitation --}}
  <dialog class="host-drawer" id="new-drawer" aria-labelledby="new-title">
    <form class="drawer-form" id="new-invite" method="POST" action="{{ route('host.invites.store') }}" novalidate>
      @csrf
      <div class="drawer-head">
        <div>
          <h2 id="new-title">New invitation</h2>
          <p>We make the registration code. The guest gets it in their letter of invitation.</p>
        </div>
        <button class="drawer-close" type="button" data-close aria-label="Close"><svg viewBox="0 0 24 24"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
      </div>
      <div class="drawer-body">
        <div class="drawer-grid">
          <p class="hint span-2"><span class="req" aria-hidden="true">*</span> Required</p>
          <p class="form-error span-2" role="alert" data-form-error hidden></p>
          <h3 class="drawer-sub span-2">Person 1 <span>The invitee: the letter is addressed to them</span></h3>
          <div class="field span-2">
            <label for="ni-type">Pass type <span class="req" aria-hidden="true">*</span></label>
            <select id="ni-type" name="type" required aria-describedby="ni-type-hint">
              <option value="">Choose a pass type</option>
              @foreach ($types as $t)<option>{{ $t }}</option>@endforeach
            </select>
            <p class="hint" id="ni-type-hint">Sets the badge they get when they register.</p>
          </div>
          <div class="field">
            <label for="ni-title">Title <span class="opt">(optional)</span></label>
            <select id="ni-title" name="title"><option value=""></option>@foreach (['Mr', 'Mrs', 'Ms', 'Dr', 'Prof.', 'Hon.', 'Chief', 'Engr.'] as $t)<option>{{ $t }}</option>@endforeach</select>
          </div>
          <div></div>
          <div class="field"><label for="ni-first">First name <span class="req" aria-hidden="true">*</span></label><input id="ni-first" name="firstname" autocomplete="off" required maxlength="100"></div>
          <div class="field"><label for="ni-last">Last name <span class="req" aria-hidden="true">*</span></label><input id="ni-last" name="lastname" autocomplete="off" required maxlength="100"></div>
          <div class="field span-2"><label for="ni-email">Email address <span class="req" aria-hidden="true">*</span></label><input id="ni-email" name="email" type="email" autocomplete="off" required maxlength="190"></div>
          <div class="field span-2"><label for="ni-org">Organisation <span class="opt">(optional)</span></label><input id="ni-org" name="organisation" maxlength="190"></div>
          <div class="field"><label for="ni-position">Designation <span class="opt">(optional)</span></label><input id="ni-position" name="position" maxlength="190"></div>
          <div class="field"><label for="ni-phone">Phone number <span class="opt">(optional)</span></label><input id="ni-phone" name="contactnumber" type="tel" maxlength="40"></div>

          <div class="span-2 guests" data-guests data-max="{{ \App\Models\Invite::MAX_PASSES - 1 }}">
            <h3 class="drawer-sub">Other people on this code <span>Optional. Fill in a form for each colleague registering with the same code. Their details are filled in for them on the registration page, and each gets their own badge.</span></h3>
            <div class="guest-list" data-guest-list></div>
            <button class="button-ghost guest-add" type="button" data-guest-add><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>Add a person</button>
            <template data-guest-template>
              <fieldset class="guest-card">
                <legend>Person <span data-guest-num></span></legend>
                <button class="host-icon-btn guest-remove" type="button" data-guest-remove aria-label="Remove this person"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
                <div class="drawer-grid">
                  <div class="field span-2"><label data-for="type">Pass type <span class="req" aria-hidden="true">*</span></label><select data-name="type" required><option value="">Choose a pass type</option>@foreach ($types as $t)<option>{{ $t }}</option>@endforeach</select></div>
                  <div class="field"><label data-for="title">Title <span class="opt">(optional)</span></label><select data-name="title"><option value=""></option>@foreach (['Mr', 'Mrs', 'Ms', 'Dr', 'Prof.', 'Hon.', 'Chief', 'Engr.'] as $t)<option>{{ $t }}</option>@endforeach</select></div>
                  <div></div>
                  <div class="field"><label data-for="firstname">First name <span class="req" aria-hidden="true">*</span></label><input data-name="firstname" autocomplete="off" required maxlength="100"></div>
                  <div class="field"><label data-for="lastname">Last name <span class="req" aria-hidden="true">*</span></label><input data-name="lastname" autocomplete="off" required maxlength="100"></div>
                  <div class="field span-2"><label data-for="email">Email address <span class="req" aria-hidden="true">*</span></label><input data-name="email" type="email" autocomplete="off" required maxlength="190"></div>
                  <div class="field span-2"><label data-for="organisation">Organisation <span class="opt">(optional, person 1’s if blank)</span></label><input data-name="organisation" maxlength="190"></div>
                  <div class="field"><label data-for="position">Designation <span class="opt">(optional)</span></label><input data-name="position" maxlength="190"></div>
                  <div class="field"><label data-for="contactnumber">Phone number <span class="opt">(optional)</span></label><input data-name="contactnumber" type="tel" maxlength="40"></div>
                </div>
              </fieldset>
            </template>
          </div>

          <h3 class="drawer-sub span-2">Sending</h3>
          <div class="field span-2">
            <label for="ni-send">Send the code to <span class="opt">(optional)</span></label>
            <input id="ni-send" name="send_to" type="email" autocomplete="off" maxlength="190" aria-describedby="ni-send-hint">
            <p class="hint" id="ni-send-hint">Used by <b>Create and email</b>. Leave it blank to send it to person 1. The email lists everyone on the code.</p>
          </div>
          <div class="field span-2"><label for="ni-note">Note <span class="opt">(optional, only admins see it)</span></label><textarea id="ni-note" name="note" maxlength="1000"></textarea></div>
        </div>
      </div>
      <div class="drawer-foot">
        <button class="button-gold" type="submit" name="then" value="email" data-loading-text="Creating…">{!! $mail !!}Create and email</button>
        <button class="button-ghost" type="submit" name="then" value="save" data-loading-text="Creating…">Create only</button>
      </div>
    </form>
  </dialog>

  {{-- Email a code: the host types the address --}}
  <dialog class="host-drawer" id="send-drawer" aria-labelledby="send-title">
    <form class="drawer-form" method="POST" novalidate data-send-form>
      <div class="drawer-head">
        <div>
          <h2 id="send-title">Email code <span data-send-code></span></h2>
          <p data-send-people></p>
        </div>
        <button class="drawer-close" type="button" data-close aria-label="Close"><svg viewBox="0 0 24 24"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
      </div>
      <div class="drawer-body">
        <div class="drawer-grid">
          <p class="form-error span-2" role="alert" data-form-error hidden></p>
          <div class="field span-2">
            <label for="send-email">Send it to <span class="req" aria-hidden="true">*</span></label>
            <input id="send-email" name="email" type="email" autocomplete="off" required maxlength="190" aria-describedby="send-hint">
            <p class="hint" id="send-hint">The email has the code, the registration link and everyone it registers, like the printed letter.</p>
          </div>
        </div>
      </div>
      <div class="drawer-foot">
        <button class="button-gold" type="submit" data-loading-text="Sending…">{!! $mail !!}Send</button>
        <button class="button-ghost" type="button" data-close>Cancel</button>
      </div>
    </form>
  </dialog>

  {{-- Bulk upload --}}
  <dialog class="host-drawer" id="bulk-drawer" aria-labelledby="bulk-title" data-check-url="{{ route('host.invites.check') }}" data-import-url="{{ route('host.invites.import') }}">
    <div class="drawer-form">
      <div class="drawer-head">
        <div>
          <h2 id="bulk-title">Bulk upload</h2>
          <p>Add many invitations at once from the template.</p>
        </div>
        <button class="drawer-close" type="button" data-close aria-label="Close"><svg viewBox="0 0 24 24"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
      </div>

      <div class="drawer-body" data-bulk-start>
        <div class="bulk-step">
          <span class="bulk-num" aria-hidden="true">1</span>
          <div>
            <h3>Download the template</h3>
            <p>An Excel sheet with the columns the upload expects and an example row. Fill one guest per row.</p>
            <a class="button-ghost" href="{{ route('invites.import.template') }}" data-template>{!! $icon('M12 4v11m-5-5 5 5 5-5M5 20h14') !!}Invitations template (.xlsx)</a>
          </div>
        </div>
        <div class="bulk-step">
          <span class="bulk-num" aria-hidden="true">2</span>
          <div>
            <h3>Upload the filled template</h3>
            <label class="dropzone" data-dropzone>
              {!! $icon('M12 16V4m-5 5 5-5 5 5M5 20h14') !!}
              <span><b>Choose a file</b> or drop it here</span>
              <small>.xlsx, .xls or .csv, up to 1,000 guests</small>
              <input type="file" accept=".xlsx,.xls,.csv" data-file>
            </label>
            <p class="hint" data-checking hidden style="margin-top: 10px">Checking the file…</p>
            <p class="form-error" role="alert" data-bulk-error hidden style="margin-top: 10px"></p>
          </div>
        </div>
      </div>

      <div class="drawer-body" data-bulk-checked hidden>
        <div class="bulk-file">
          {!! $icon('M14 3H7v18h10V6zM14 3v3h3') !!}
          <div><strong data-file-name></strong><span data-file-rows></span></div>
          <button class="host-link" type="button" data-bulk-reset>Change file</button>
        </div>
        <div class="bulk-counts"><div><b data-bulk-ready></b><span>ready to import</span></div><div data-bulk-bad-box><b data-bulk-bad></b><span>need fixing</span></div></div>
        <div data-bulk-problems-box>
          <h3 style="font-family: var(--sans); font-size: .82rem; font-weight: 800">Rows that need fixing</h3>
          <ul class="bulk-problems" data-bulk-problems></ul>
          <p class="hint" style="margin-top: 8px">Nothing is imported until every row is right. Fix these rows in the sheet, then choose <b>Change file</b> and upload it again.</p>
        </div>
        <label class="host-check" style="margin-top: 14px" data-bulk-email-box><input type="checkbox" checked data-bulk-email> Email the invitations as soon as they’re imported</label>
      </div>

      <div class="drawer-foot" data-bulk-foot hidden>
        <button class="button-gold" type="button" data-import data-loading-text="Importing…">Import</button>
        <button class="button-ghost" type="button" data-close>Cancel</button>
      </div>
    </div>
  </dialog>
@endsection
