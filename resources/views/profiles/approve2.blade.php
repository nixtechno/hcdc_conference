@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
            <h2><a href="{{url('/profiles')}}" class="btn btn-primary btn-square m-b-0"><i class="icon-arrow-left"></i></a><strong class="m-10">Profiles -Pending Approval</strong></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIPS SUMMIT CONFERENCE</a></li>
                <li>Profiles</li>
                <li class="active">Pending</li>
              </ol>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12">
                  <p>
                    <a href="{{url('profiles')}}">Active({{$acount}})</a> | <a href="{{url('profiles_approve')}}">Pending({{$pcount}})</a> | <a href="{{url('profiles_trash')}}">Trash({{$tcount}})</a>
                  </p>
                    <table class="table table-striped data-table p-t-0" style="border: 1px solid #ccc;">
                    <thead>
                      <tr>
                        <th style="width:" class="unseen text-center">S/N</th>
                        <th  style="text-transform: capitalize;">Full Name</th>
                        <th  style="text-transform: capitalize;">Email</th>
                        <th  style="text-transform: capitalize;">Attendee Type</th>
                        <th  style="text-transform: capitalize;">Organisation</th>
                        <th  style="text-transform: capitalize;">Date</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php $i =1;?>
                       
                      @foreach ($data as $item)
                      <tr>
                        <td class="delete-wprs">
                           {{$i++}}
                        </td>
                        <td class="effect-layla">{{$item->title.' '.$item->firstname.' '.$item->lastname}}</td>
                        <td>{{$item->email}}</td>
                        <td>{{$item->type}}</td>
                        <td>{{$item->organisation}}</td>
                        <td><p> Created <br>{{$item->created_at}}</p></td>
                      </tr>
                      @endforeach
                      
                    </tbody>
                    <tfoot>
                        <tr>
                        <th style="width:" class="unseen text-center">S/N</th>
                        <th  style="text-transform: capitalize;">Full Name</th>
                        <th  style="text-transform: capitalize;">Email</th>
                        <th  style="text-transform: capitalize;">Attendee Type</th>
                        <th  style="text-transform: capitalize;">Organisation</th>
                        <th  style="text-transform: capitalize;">Date</th>
                      </tr>
                    </tfoot>
                  </table>
                  
    
                <!-- </div> -->
              <!-- </div> -->
            </div>
          </div>
        </div>

           @endsection