@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
            <h2><a href="{{ route('users.index') }}" class="btn btn-primary btn-square m-b-0">Back</a></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIPS SUMMIT CONFERENCE</a></li>
                <li class="active">Users</li>
              </ol>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12">
              <table class="table table-striped table-bordered data-table p-t-0" style="border: 1px solid #ccc;">
                <tr>
                    <th>Name</th>
                    <td>{{ $user->name }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $user->email }}</td>
                </tr>
                <tr>
                    <th>Roles</th>
                    <td>@if(!empty($user->getRoleNames()))
                @foreach($user->getRoleNames() as $v)
                    <label class="badge badge-success">{{ $v }}</label>
                @endforeach
            @endif</td>
                </tr> 
              </table>
            </div>
          </div>
        </div>
@endsection