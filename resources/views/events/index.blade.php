@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
            <h2><strong>Events</strong></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIPS SUMMIT CONFERENCE</a></li>
                <li class="active">Events</li>
              </ol>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-4">
              <h4 class="width-100p">Add Event</h4>
              <div class="row">
                <div class="col-sm-12">
                  <form class="form-horizontal" role="form" action="{{route('events.store')}}" method="POST" >{{ csrf_field() }}
                  <input type="text" id="firstname" class="form-control form-white" name="event_name" placeholder="Event Name"><br><br>
                  <input type="number" id="firstname" class="form-control form-white" name="capacity" placeholder="Capacity"><br><br>
                  <input type="date" id="firstname" class="form-control form-white" name="scheduled_date" placeholder="Scheduled Date"><br><br>
                  <textarea rows="7" name="description" id="message" class="form-control form-white" placeholder="Description"></textarea>
                  <button type="submit" class="btn btn-primary m-t-20">Add Event</button>
                  </form>
                </div>
              </div>
            </div>
            <div class="col-lg-8">
                <h4 class="width-100p">All Events</h4>
                  <table class="table table-striped p-t-0" style="border: 1px solid #ccc;">
                    <thead>
                      <tr>
                        <th style="width:" class="unseen text-center">#</th>
                        <th  style="text-transform: capitalize;">Event Name</th>
                        <th  style="text-transform: capitalize;">Description</th>
                        <th  style="text-transform: capitalize;">Capacity</th>
                        <th  style="text-transform: capitalize;">Scheduled Date</th>
                        <th  style="text-transform: capitalize;">Date</th>
                        <th></th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($events as $event)
                      <tr class="item-row">
                        <td class="delete-wpr">
                          <p class="qty text-center">{{ ++$i }}</p>
                        </td>
                        <td class="effect-layla">
                          <div class="">
                            <p>{{ $event->event_name }}
                                
                                <br>
                                <small><a href="{{route('events.show',$event->id)}}">Assign Profiles</a></small>
                            </p>
                          </div>
                        </td>
                        <td class="">{{ $event->description }}</td>
                        <td class="">{{ $event->capacity }}</td>
                        <td class=""><span aria-hidden="true">{{ $event->scheduled_date }}</span></td>
                        <td><p> Created <br>{{ $event->created_at }}</p></td>
                        <td><form action="{{ route('events.destroy',$event->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-link c-red"><i>Delete</i></button>
                                </form></td>
                      </tr>
                      @endforeach
                    </tbody>
                    <tfoot>
                     <tr>
                        <th style="width:" class="unseen text-center">#</th>
                        <th  style="text-transform: capitalize;">Event Name</th>
                        <th  style="text-transform: capitalize;">Description</th>
                        <th  style="text-transform: capitalize;">Capacity</th>
                        <th  style="text-transform: capitalize;">Scheduled Date</th>
                        <th  style="text-transform: capitalize;">Date</th>
                        <th></th>
                      </tr>
                    </tfoot>
                  </table>
                <!-- </div> -->
              <!-- </div> -->
            </div>
          </div>
        </div>
           @endsection