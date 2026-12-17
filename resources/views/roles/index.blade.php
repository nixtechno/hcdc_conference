@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
            <h2><strong class="m-10">Roles</strong>
                @can('role-create')
                   <a class="btn btn-success" href="{{ route('roles.create') }}">New</a>
                @endcan
            </h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIPS SUMMIT CONFERENCE</a></li>
                <li class="active">Roles</li>
              </ol>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12">
              @if ($message = Session::get('success'))
              <div class="alert alert-success">
                <p>{{ $message }}</p>
              </div>
              @endif
              <table class="table table-striped table-bordered data-table p-t-0" style="border: 1px solid #ccc;">
                <thead>
                  <tr>
                    <th style="width:" class="unseen text-center" width="1%">#</th>
                    <th  style="text-transform: capitalize;" width="20%">Name</th>
                    <th  style="text-transform: capitalize;" width="15%">Action</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($roles as $key => $role)
                        <tr>
                            <td>{{ ++$i }}</td>
                            <td>{{ $role->name }}</td>
                            <td>
                                <a class="btn btn-info btn-xs" href="{{ route('roles.show',$role->id) }}">Show</a>
                                @can('role-edit')
                                    <a class="btn btn-primary btn-xs" href="{{ route('roles.edit',$role->id) }}">Edit</a>
                                @endcan
                                @can('role-delete')
                                    {!! Form::open(['method' => 'DELETE','route' => ['roles.destroy', $role->id],'style'=>'display:inline']) !!}
                                        {!! Form::submit('Delete', ['class' => 'btn btn-danger btn-xs']) !!}
                                    {!! Form::close() !!}
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                  <tr>
                    <th style="width:" class="unseen text-center">#</th>
                    <th  style="text-transform: capitalize;">Name</th>
                    <th  style="text-transform: capitalize;">Action</th>
                  </tr>
                </tfoot> 
              </table>
              {!! $roles->render() !!}
            </div>
          </div>
        </div>
@endsection