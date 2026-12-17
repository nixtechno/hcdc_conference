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
                  <form class="form-horizontal" role="form" action="{{route('bookings.store')}}" method="POST" >{{ csrf_field() }}
                  <input type="text" id="firstname" class="form-control form-white" name="hotel_name" placeholder="Event Name"><br><br>
                  <input type="text" id="firstname" class="form-control form-white" name="contact_person" placeholder="Capacity"><br><br>
                  <input type="text" id="firstname" class="form-control form-white" name="contact_person_mobile" placeholder="Scheduled Date"><br><br>
                  <textarea rows="7" name="message" id="message" class="form-control form-white" placeholder="Description"></textarea>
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
                      </tr>
                    </thead>
                    <tbody>
                      {{-- @foreach ($hotel as $item) --}}
                      <tr class="item-row">
                        <td class="delete-wpr">
                          <p class="qty text-center"><input type="checkbox"></p>
                        </td>
                        <td class="effect-layla">
                          <div class="text-primary">
                            <p><strong></strong></p>
                          </div>
                          {{-- <p class="width-100p"></p> --}}
                        </td>
                        <td class="text-primary"></td>
                        <td class="text-primary"></td>
                        <td class="text-primary"><span aria-hidden="true"></span></td>
                        {{-- <td><i class="glyphicon glyphicon-comment">1</i></td> --}}
                        <td><p> Created <br></p></td>
                      </tr>
                      {{-- @endforeach --}}
                      {{-- <tr class="item-row">
                        <td valign="top" colspan="7" class="">
                            <div align="center"><center>No data available in table</center><br> <br>
                                <center><img src="{{asset('addnewitem.svg')}}" width="150"></center><br><br>
                            <div>
                        </td>
                      </tr>                       --}}
                    </tbody>
                    <tfoot>
                     <tr>
                        <th style="width:" class="unseen text-center">#</th>
                        <th  style="text-transform: capitalize;">Event Name</th>
                        <th  style="text-transform: capitalize;">Description</th>
                        <th  style="text-transform: capitalize;">Capacity</th>
                        <th  style="text-transform: capitalize;">Scheduled Date</th>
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