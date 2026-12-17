@extends('layouts.master')

@section('content')
@include('invites.partials.styles')
<div class="page-content inv">
  <div class="inv-head">
    <div>
      <h2><strong>Invitations</strong></h2>
      <p class="inv-sub">Personal invitations with a registration code. Print the letter or email it to the guest.</p>
    </div>
    <div>
      <a href="{{ route('invites.import') }}" class="btn btn-default"><i class="fa fa-upload"></i> Bulk upload</a>
      <a href="{{ route('invites.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> New invitation</a>
    </div>
  </div>

  @include('invites.partials.flash')

  @php
    $tabs = ['' => ['All', $counts['all']], 'not_sent' => ['Not sent', $counts['not_sent']], 'emailed' => ['Emailed', $counts['emailed']], 'registered' => ['Registered', $counts['registered']]];
  @endphp
  <ul class="inv-tabs">
    @foreach ($tabs as $key => [$label, $count])
      <li><a href="{{ route('invites.index', array_filter(['status' => $key, 'type' => $type, 'q' => request('q')])) }}" class="{{ $status === $key ? 'active' : '' }}">{{ $label }} ({{ $count }})</a></li>
    @endforeach
  </ul>

  <form method="GET" action="{{ route('invites.index') }}" class="inv-filters" role="search">
    @if ($status !== '')<input type="hidden" name="status" value="{{ $status }}">@endif
    <label class="sr-only" for="inv-q">Search</label>
    <input id="inv-q" type="search" name="q" value="{{ request('q') }}" class="form-control form-white" placeholder="Search name, email, organisation or code">
    <label class="sr-only" for="inv-type">Pass type</label>
    <select id="inv-type" name="type" class="form-control form-white">
      <option value="">All pass types</option>
      @foreach (\App\Models\Invite::TYPES as $option)
        <option {{ $type === $option ? 'selected' : '' }}>{{ $option }}</option>
      @endforeach
    </select>
    <button type="submit" class="btn btn-default">Filter</button>
    @if (request('q') || $type !== '')<a href="{{ route('invites.index', array_filter(['status' => $status])) }}">Clear</a>@endif
  </form>

  @if ($invites->isEmpty())
    <div class="inv-empty">
      @if ($counts['all'] === 0)
        <p>No invitations yet.</p>
        <a href="{{ route('invites.create') }}" class="btn btn-primary">Create the first invitation</a>
      @else
        <p>No invitations match these filters.</p>
      @endif
    </div>
  @else
    <div class="table-responsive">
      <table class="table table-striped inv-table" style="border:1px solid #ddd">
        <thead>
          <tr>
            <th scope="col">Code</th>
            <th scope="col">Guest</th>
            <th scope="col">Pass type</th>
            <th scope="col">Status</th>
            <th scope="col">Created</th>
            <th scope="col"><span class="sr-only">Actions</span></th>
          </tr>
        </thead>
        <tbody>
          @foreach ($invites as $invite)
            <tr>
              <td><a href="{{ route('invites.show', $invite) }}" class="inv-code">{{ $invite->code }}</a></td>
              <td>
                <a href="{{ route('invites.show', $invite) }}"><strong>{{ $invite->full_name }}</strong></a>
                <div class="inv-muted">{{ implode(' · ', array_filter([$invite->organisation, $invite->email])) }}</div>
              </td>
              <td>{{ $invite->type }}</td>
              <td>@include('invites.partials.status')</td>
              <td>{{ $invite->created_at->format('j M Y') }}<div class="inv-muted">{{ optional($invite->creator)->name }}</div></td>
              <td>
                <div class="inv-actions">
                  <a href="{{ route('invites.letter', $invite) }}" target="_blank" class="btn btn-default btn-sm" title="Print letter"><i class="fa fa-print"></i> Print</a>
                  @unless ($invite->is_registered)
                    <form method="POST" action="{{ route('invites.send', $invite) }}">
                      @csrf
                      <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-envelope"></i> {{ $invite->emailed_at ? 'Resend' : 'Email' }}</button>
                    </form>
                  @endunless
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $invites->links() }}
  @endif
</div>
@endsection
