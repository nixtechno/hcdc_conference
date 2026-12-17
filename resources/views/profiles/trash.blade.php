@extends('layouts.master')
@section('project')
{{$projects->eventcode}}
@endsection
@section('content')
<div class="page-content">
<div class="header">
            <h2><a href="{{url('/profiles')}}" class="btn btn-primary btn-square m-b-0"><i class="icon-arrow-left"></i></a><strong class="m-10">Profiles -Trash</strong></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li>Profiles</li>
                <li class="active">Trash</li>
              </ol>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12">
                  <p>
                    <a href="{{url('profiles')}}">Active({{$acount}})</a> | <a href="{{url('profiles_approve')}}">Pending({{$pcount}})</a> | <a href="{{url('profiles_trash')}}">Trash({{$tcount}})</a>
                    </p> <table class="table table-striped p-t-0" style="border: 1px solid #ccc;">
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
                      <?php $i = 1;?>
                      @foreach ($data as $item)
                      <tr>
                        <td class="delete-wprs">
                           {{$i++}}
                        </td>
                        <td class="effect-layla">
                          <form action="{{ url('profiles_restore',$item->id) }}" method="GET" id='sub1'>
                          </form>
                          <form action="{{ url('profile_destroytrash',$item->id) }}" method="POST" id='sub'>
                          <p>{{$item->title.' '.$item->firstname.' '.$item->lastname}}</p>
                          @csrf
                          @method('GET')
                          <p class="width-100p"><small><a href="#" onclick="document.getElementById('sub').submit()" class="c-red"><i>Delete Permanently</i></a> | 
                            <a href="#" onclick="document.getElementById('sub1').submit()" class="c-green">Restore</a></small></p>

                          </form>
                        </td>
                        {{-- <form action="{{ route('sponsors.update',$item->id) }}" method="POST">@csrf
                          @method('PUT')<input type="hidden" name="trash" value="1"/>
                          <p class="width-100p"><small><button type="submit" class="btn btn-sm btn-link">Restore</button>
                        </form> --}}
                        <td>{{$item->email}}</td>
                        <td>{{$item->type}}</td>
                        <td>{{$item->organisation}}</td>
                        <td><p> Deleted <br>{{$item->deleted_at}}</p></td>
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
                  {!! $data->links() !!}
    
                <!-- </div> -->
              <!-- </div> -->
            </div>
          </div>
        </div>
           @endsection