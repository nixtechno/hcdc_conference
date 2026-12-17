<style>
  .va-sidebar-intro { padding: 18px 18px 14px; border-bottom: 1px solid rgba(255,255,255,.08); }
  .va-sidebar-intro strong, .va-sidebar-intro span { display: block; }
  .va-sidebar-intro strong { color: #fff; font-size: 16px; margin-bottom: 4px; }
  .va-sidebar-intro span { color: rgba(255,255,255,.72); font-size: 12px; line-height: 1.45; }
  .va-sidebar-actions { padding: 14px 18px 0; }
  .va-sidebar-actions .btn { text-align: left; }
</style>

<div class="va-sidebar-intro">
  <strong>Virtual Attendance</strong>
  <span>Manage virtual attendees, sessions, Q&amp;A, polls, and certificates.</span>
</div>

<div class="va-sidebar-actions">
  <a href="{{ url('dashboard') }}" class="btn btn-primary btn-block">
    <i class="fa fa-arrow-left"></i> Main Dashboard
  </a>
</div>

<ul class="nav nav-sidebar" style="margin-top:14px">
  <li class="tm {{ request()->routeIs('va.dashboard') ? 'active' : '' }}">
    <a href="{{ route('va.dashboard') }}">
      <i class="glyphicon glyphicon-dashboard"></i><span>Dashboard</span>
    </a>
  </li>
  <li class="tm {{ request()->routeIs('va.index') ? 'active' : '' }}">
    <a href="{{ route('va.index') }}">
      <i class="icons-faces-users-04"></i><span>Attendees</span>
    </a>
  </li>
  <li class="tm {{ request()->routeIs('va.attendees.*') ? 'active' : '' }}">
    <a href="{{ route('va.attendees.add') }}">
      <i class="fa fa-user-plus"></i><span>Add Attendees</span>
    </a>
  </li>
  <li class="tm {{ request()->routeIs('va.events') ? 'active' : '' }}">
    <a href="{{ route('va.events') }}">
      <i class="fa fa-calendar"></i><span>Events</span>
    </a>
  </li>
  <li class="tm {{ request()->routeIs('va.sessions') ? 'active' : '' }}">
    <a href="{{ route('va.sessions') }}">
      <i class="fa fa-video-camera"></i><span>Sessions</span>
    </a>
  </li>
  <li class="tm {{ request()->routeIs('va.questions') ? 'active' : '' }}">
    <a href="{{ route('va.questions') }}">
      <i class="fa fa-question-circle"></i><span>Q&amp;A</span>
    </a>
  </li>
  <li class="tm {{ request()->routeIs('va.polls') ? 'active' : '' }}">
    <a href="{{ route('va.polls') }}">
      <i class="fa fa-bar-chart"></i><span>Polls</span>
    </a>
  </li>
  <li class="tm {{ request()->routeIs('va.certificates') ? 'active' : '' }}">
    <a href="{{ route('va.certificates') }}">
      <i class="fa fa-certificate"></i><span>Certificates</span>
    </a>
  </li>
  <li class="tm {{ request()->routeIs('va.settings') ? 'active' : '' }}">
    <a href="{{ route('va.settings') }}">
      <i class="fa fa-cog"></i><span>Settings</span>
    </a>
  </li>
</ul>
