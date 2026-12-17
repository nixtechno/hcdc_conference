<style>
  .vip-sidebar-intro {
    padding: 18px 18px 14px;
    border-bottom: 1px solid rgba(255, 255, 255, .08);
  }

  .vip-sidebar-intro strong,
  .vip-sidebar-intro span {
    display: block;
  }

  .vip-sidebar-intro strong {
    color: #fff;
    font-size: 16px;
    margin-bottom: 4px;
  }

  .vip-sidebar-intro span {
    color: rgba(255, 255, 255, .72);
    font-size: 12px;
    line-height: 1.45;
  }

  .vip-sidebar-actions {
    padding: 14px 18px 0;
  }

  .vip-sidebar-actions .btn {
    text-align: left;
  }

  .vip-sidebar-role {
    padding: 8px 18px 6px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: .5px;
    text-transform: uppercase;
    color: rgba(255,255,255,.45);
  }
</style>

<div class="vip-sidebar-intro">
  <strong>VIP Area</strong>
  <span>Manage guests, flights, hotels, concierge handling, and protocol movement.</span>
</div>

@php($sidebarRole = optional(Auth::user()->roles->first())->name)
@if($sidebarRole)
  <div class="vip-sidebar-role">{{ $sidebarRole }}</div>
@endif

<div class="vip-sidebar-actions">
  <a href="{{ url('dashboard') }}" class="btn btn-primary btn-block">
    <i class="fa fa-arrow-left"></i>
    Main Dashboard
  </a>
</div>

<ul class="nav nav-sidebar" style="margin-top: 14px">
  {{-- Dashboard: everyone --}}
  <li class="tm {{ request()->routeIs('vip.dashboard') || request()->routeIs('vip.index') ? 'active' : '' }}">
    <a href="{{ route('vip.dashboard') }}">
      <i class="glyphicon glyphicon-dashboard"></i>
      <span>Dashboard</span>
    </a>
  </li>

  {{-- Guest Management: everyone --}}
  <li class="tm {{ request()->routeIs('vip.guests') || request()->routeIs('vip.show') ? 'active' : '' }}">
    <a href="{{ route('vip.guests') }}">
      <i class="icons-faces-users-04"></i>
      <span>Guest Management</span>
    </a>
  </li>

  {{-- Movement Timeline: everyone --}}
  <li class="tm {{ request()->routeIs('vip.movement-timeline') ? 'active' : '' }}">
    <a href="{{ route('vip.movement-timeline') }}">
      <i class="fa fa-exchange"></i>
      <span>Movement Timeline</span>
    </a>
  </li>

  {{-- Flight Management: Protocol Officer, Protocol Lead, Admin, Director --}}
  @if(Auth::user()->hasAnyRole(['Admin', 'Director', 'Protocol Officer', 'Protocol Lead']))
  <li class="tm {{ request()->routeIs('vip.flights') ? 'active' : '' }}">
    <a href="{{ route('vip.flights') }}">
      <i class="fa fa-plane"></i>
      <span>Flight Management</span>
    </a>
  </li>
  @endif

  {{-- Hotel Management: Hotel Officer, Concierge, Concierge Lead, Admin, Director --}}
  @if(Auth::user()->hasAnyRole(['Admin', 'Director', 'Hotel Officer', 'Concierge', 'Concierge Lead']))
  <li class="tm {{ request()->routeIs('vip.hotels') ? 'active' : '' }}">
    <a href="{{ route('vip.hotels') }}">
      <i class="fa fa-hotel"></i>
      <span>Hotel Management</span>
    </a>
  </li>
  @endif

  {{-- Concierge Management: Concierge Lead, Admin, Director --}}
  @if(Auth::user()->hasAnyRole(['Admin', 'Director', 'Concierge Lead']))
  <li class="tm {{ request()->routeIs('vip.concierge') ? 'active' : '' }}">
    <a href="{{ route('vip.concierge') }}">
      <i class="fa fa-bell"></i>
      <span>Concierge Management</span>
    </a>
  </li>
  @endif

  {{-- Protocol Management: Protocol Officer, Protocol Lead, Admin, Director --}}
  @if(Auth::user()->hasAnyRole(['Admin', 'Director', 'Protocol Officer', 'Protocol Lead']))
  <li class="tm {{ request()->routeIs('vip.protocol') ? 'active' : '' }}">
    <a href="{{ route('vip.protocol') }}">
      <i class="fa fa-car"></i>
      <span>Protocol Management</span>
    </a>
  </li>
  @endif

  {{-- Notifications: everyone --}}
  <li class="tm {{ request()->routeIs('vip.notifications') ? 'active' : '' }}">
    <a href="{{ route('vip.notifications') }}">
      <i class="fa fa-bell-o"></i>
      <span>Notification</span>
    </a>
  </li>

  {{-- Settings: Admin, Director only --}}
  @if(Auth::user()->hasAnyRole(['Admin', 'Director']))
  <li class="tm {{ request()->routeIs('vip.settings') ? 'active' : '' }}">
    <a href="{{ route('vip.settings') }}">
      <i class="fa fa-cog"></i>
      <span>Settings</span>
    </a>
  </li>
  @endif
</ul>
