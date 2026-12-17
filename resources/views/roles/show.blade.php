@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
            <h2><a href="{{ route('roles.index') }}" class="btn btn-primary btn-square m-b-0">Back</a></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIPS SUMMIT CONFERENCE</a></li>
                <li class="active">Roles</li>
              </ol>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12">
              <table class="table table-striped table-bordered data-table p-t-0" style="border: 1px solid #ccc;">
                <tr>
                    <th>Name</th>
                    <td>{{ $role->name }}</td>
                </tr>
                <tr>
                    <th>Permissions</th>
                    <td>
                        @if(!empty($rolePermissions))
                            @foreach($rolePermissions as $v)
                                <label class="label label-success label-bg">{{ $v->name }}</label>
                            @endforeach
                        @endif
                    </td>
                </tr> 
              </table>
            </div>
          </div>
        </div>
@endsection