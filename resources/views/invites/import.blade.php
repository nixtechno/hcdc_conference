@extends('layouts.master')

@section('content')
@include('invites.partials.styles')
<div class="page-content inv">
  <div class="inv-head">
    <div>
      <h2><strong>Bulk upload invitations</strong></h2>
      <p class="inv-sub">Create many invitations at once from a spreadsheet. Each guest gets their own registration code.</p>
    </div>
    <a href="{{ route('invites.index') }}">Back to invitations</a>
  </div>

  @include('invites.partials.flash')

  @if ($errors->any())
    <div class="alert alert-danger" role="alert">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
  @endif

  @if ($problems)
    <div class="inv-group">
      <h4>Rows to fix</h4>
      <p class="inv-muted" style="margin:-6px 0 10px">Row numbers match the rows in your spreadsheet. The other rows were fine, but nothing is created until every row passes.</p>
      <table class="table inv-table">
        <thead><tr><th style="width:70px">Row</th><th style="width:220px">Guest</th><th>Problem</th></tr></thead>
        <tbody>
          @foreach ($problems as $row => $problem)
            <tr>
              <td><strong>{{ $row }}</strong></td>
              <td>{{ $problem['name'] ?: '—' }}</td>
              <td>@foreach ($problem['messages'] as $message)<div>{{ $message }}</div>@endforeach</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif

  <div style="max-width:760px">
    <div class="inv-group">
      <h4>1. Download the template</h4>
      <p>An Excel file with the right columns and a pass type list. Fill in one guest per row. Pass type, first name, last name and email are required; the rest are optional.</p>
      <a href="{{ route('invites.import.template') }}" class="btn btn-default"><i class="fa fa-download"></i> Download template (.xlsx)</a>
    </div>

    <div class="inv-group">
      <h4>2. Upload the filled-in file</h4>
      <form method="POST" action="{{ route('invites.import.store') }}" enctype="multipart/form-data" onsubmit="this.querySelector('[type=submit]').disabled=true; this.querySelector('[type=submit]').innerHTML='<i class=\'fa fa-spinner fa-spin\'></i> Uploading…';">
        @csrf
        <div class="form-group">
          <label for="file">Spreadsheet</label>
          <input id="file" type="file" name="file" accept=".xlsx,.xls,.csv" required>
          <p class="inv-muted" style="margin-top:6px">Excel (.xlsx, .xls) or CSV, up to 1,000 guests and 5 MB.</p>
        </div>
        <div class="checkbox">
          <label><input type="checkbox" name="email" value="1" {{ old('email') ? 'checked' : '' }}> Email each guest their invitation straight away</label>
        </div>
        <p class="inv-muted">Leave it unticked to check the list first, then print or email invitations from the list.</p>
        <button type="submit" class="btn btn-primary"><i class="fa fa-upload"></i> Upload and create invitations</button>
      </form>
    </div>
  </div>
</div>
@endsection
