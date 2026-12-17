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
            <div class="col-lg-12">
                <h4 class="width-100p">All Events</h4>
                  <table class="table table-striped p-t-0" style="border: 1px solid #ccc;">
                    <thead>
                      <tr>
                        <th style="width:" class="unseen text-center">#</th>
                        <th  style="text-transform: capitalize;">Event Name</th>
                        <th  style="text-transform: capitalize;">Capacity</th>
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
                            <p>
                                {{ $event->event_name }}
                            </p>
                          </div>
                        </td>
                        <td class="">{{ $event->capacity }}</td>
                        <td><p> Created <br>{{ $event->created_at }}</p></td>
                        <td>
                            <a href="{{ url('eventAttend',$event->id) }}" class="btn btn-md btn-primary" target="_blank">Capture Attendance</a>
                        </td>
                      </tr>
                      @endforeach
                    </tbody>
                    <tfoot>
                     <tr>
                        <th style="width:" class="unseen text-center">#</th>
                        <th  style="text-transform: capitalize;">Event Name</th>
                        <th  style="text-transform: capitalize;">Capacity</th>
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