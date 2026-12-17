@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
            <h2><strong class="m-10">Users</strong> <a href="{{url('users/create')}}" class="btn btn-dark btn-square m-b-0">New</a></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIPS SUMMIT CONFERENCE</a></li>
                <li class="active">Users</li>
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
                    <th  style="text-transform: capitalize;" width="20%">Email</th>
                    <th  style="text-transform: capitalize;" width="25%">Role</th>
                    <th  style="text-transform: capitalize;" width="15%">Action</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($data as $key => $user)
                    <tr>
                      <td>{{ ++$i }}</td>
                      <td><a href="{{ route('users.show',$user->id) }}">{{ $user->name }}</a></td>
                      <td>{{ $user->email }}</td>
                      <td>
                        @if(!empty($user->getRoleNames()))
                          @foreach($user->getRoleNames() as $v)
                            <label class="badge badge-success">{{ $v }}</label>
                          @endforeach
                        @endif
                      </td>
                      <td>
                        <a class="btn btn-primary btn-sm" href="{{ route('users.edit',$user->id) }}">Edit</a>
                          {!! Form::open(['method' => 'DELETE','route' => ['users.destroy', $user->id],'style'=>'display:inline']) !!}
                              {!! Form::submit('Delete', ['class' => 'btn btn-danger btn-sm']) !!}
                          {!! Form::close() !!}
                      </td>
                    </tr>
                  @endforeach
                </tbody>
                <tfoot>
                  <tr>
                    <th style="width:" class="unseen text-center">#</th>
                    <th  style="text-transform: capitalize;">Name</th>
                    <th  style="text-transform: capitalize;">Email</th>
                    <th  style="text-transform: capitalize;">Role</th>
                    <th  style="text-transform: capitalize;">Action</th>
                  </tr>
                </tfoot> 
              </table>
            </div>
            {!! $data->render() !!}
          </div>
        </div>
@endsection