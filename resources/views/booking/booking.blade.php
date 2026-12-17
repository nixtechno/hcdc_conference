@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
            <h2><strong>All Bookings</strong></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIPS SUMMIT CONFERENCE</a></li>
                <li class="active">Hotel Bookings</li>
              </ol>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12">
                <h4 class="width-100p"></h4>
                  <table class="table table-striped p-t-0" style="border: 1px solid #ccc;">
                    <thead>
                      <tr>
                        <th style="width:" class="unseen text-center"><input type="checkbox"></th>
                        <th  style="text-transform: capitalize;">Profile's Full Name</th>
                        <th  style="text-transform: capitalize;">Hotel</th>
                        <th  style="text-transform: capitalize;">Contact Person</th>
                        {{-- <th  style="text-transform: capitalize;">Contact Person's number</th> --}}
                        {{-- <th><i class="glyphicon glyphicon-comment"></i></th> --}}
                        <th  style="text-transform: capitalize;">Date</th>
                      </tr>
                    </thead>
                    <tbody>
                      {{-- @foreach ($hotel as $item)
                      <tr class="item-row">
                        <td class="delete-wpr">
                          <p class="qty text-center"><input type="checkbox"></p>
                        </td>
                        <td class="effect-layla">
                          <div class="text-primary">
                            <p><strong>{{$item->hotel_name}}</strong></p>
                          </div>
                        </td>
                        <td class="text-primary">{{$item->address}}</td>
                        <td class="text-primary">{{$item->contact_person}}</td>
                        <td class="text-primary"><span aria-hidden="true">{{$item->contact_person_mobile}}</span></td>
                        <td><p> Published <br>{{$item->created_at}}</p></td>
                      </tr>
                      @endforeach --}}
                      <tr class="item-row">
                        <td valign="top" colspan="5" class="">
                            <div align="center"><center>No data available in table</center><br> <br>
                                <center><img src="{{asset('addnewitem.svg')}}" width="150"></center><br><br>
                            <div>
                        </td>
                      </tr>                      
                    </tbody>
                    <tfoot>
                     <tr>
                        <th style="width:" class="unseen text-center"><input type="checkbox"></th>
                        <th  style="text-transform: capitalize;">Profile's Full Name</th>
                        <th  style="text-transform: capitalize;">Hotel</th>
                        <th  style="text-transform: capitalize;">Contact Person</th>
                        {{-- <th  style="text-transform: capitalize;">Contact Person's number</th> --}}
                        {{-- <th><i class="glyphicon glyphicon-comment"></i></th> --}}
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