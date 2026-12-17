@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
            <h2><strong class="m-10">Sponsors/Partners Code Management</strong> <a href="{{url('/code/create')}}" class="btn btn-danger btn-square m-b-0">Generate Code</a></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIES</a></li>
                <li class="active">Sponsors</li>
              </ol>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12">
                 <table class="table table-striped p-t-0" style="border: 1px solid #ccc;">
                    <thead>
                      <tr>
                        <th style="width:" class="unseen text-center">#</th>
                        <th  style="text-transform: capitalize;">Code</th>
                        <th  style="text-transform: capitalize;">Organization</th>
                         <th  style="text-transform: capitalize;">Category</th>
                        <th  style="text-transform: capitalize;">Actioned By</th>
                        <th  style="text-transform: capitalize;">Created At</th>
                      </tr>
                    </thead>
                    <tbody>
                        <?php $i=1;?>
                        @foreach($data as $dat)
                        <tr>
                            <td>{{$i++}}</td>
                            <td><a href="{{route('code.show',$dat->id)}}">{{$dat->generated_code}}</a></td>
                            <td>{{$dat->company_name}}</td>
                            <td>{{$dat->category}}</td>
                            <td>{{$dat->name}}</td>
                            <td>{{$dat->created_at}}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
          </div>
        </div>
@endsection