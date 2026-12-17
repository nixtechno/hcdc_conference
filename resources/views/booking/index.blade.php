@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
            <h2><strong>Hotels</strong></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIPS SUMMIT CONFERENCE</a></li>
                <li class="active">Sponsors</li>
              </ol>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-4">
              <h4 class="width-100p">Add Hotel</h4>
              <div class="row">
                <div class="col-sm-12">
                  <form class="form-horizontal" role="form" action="{{route('bookings.store')}}" method="POST" >{{ csrf_field() }}
                  <input type="text" id="firstname" class="form-control form-white" name="hotel_name" placeholder="Hotel Name"><br><br>
                  <input type="text" id="firstname" class="form-control form-white" name="address" placeholder="address"><br><br>
                  <input type="text" id="firstname" class="form-control form-white" name="contact_person" placeholder="Contact person"><br><br>
                  <input type="text" id="firstname" class="form-control form-white" name="contact_person_mobile" placeholder="Contact person's mobile number">
                  <button type="submit" class="btn btn-primary m-t-20">Add Hotel</button>
                  </form>
                </div>
              </div>
            </div>
            <div class="col-lg-8">
                <h4 class="width-100p">All Hotels</h4>
                  <table class="table table-striped p-t-0" style="border: 1px solid #ccc;">
                    <thead>
                      <tr>
                        <th style="width:" class="unseen text-center"><input type="checkbox"></th>
                        <th  style="text-transform: capitalize;">Hotel</th>
                        <th  style="text-transform: capitalize;">Address</th>
                        <th  style="text-transform: capitalize;">Contact Person</th>
                        <th  style="text-transform: capitalize;">Contact Person's number</th>
                        {{-- <th><i class="glyphicon glyphicon-comment"></i></th> --}}
                        <th  style="text-transform: capitalize;">Date</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($hotel as $item)
                      <tr class="item-row">
                        <td class="delete-wpr">
                          <p class="qty text-center"><input type="checkbox"></p>
                        </td>
                        <td class="effect-layla">
                          <div class="text-primary">
                            <p><strong>{{$item->hotel_name}}</strong></p>
                          </div>
                          {{-- <p class="width-100p"></p> --}}
                        </td>
                        <td class="text-primary">{{$item->address}}</td>
                        <td class="text-primary">{{$item->contact_person}}</td>
                        <td class="text-primary"><span aria-hidden="true">{{$item->contact_person_mobile}}</span></td>
                        {{-- <td><i class="glyphicon glyphicon-comment">1</i></td> --}}
                        <td><p> Published <br>{{$item->created_at}}</p></td>
                      </tr>
                      @endforeach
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
                        <th style="width:" class="unseen text-center"><input type="checkbox"></th>
                        <th  style="text-transform: capitalize;">Hotel</th>
                        <th  style="text-transform: capitalize;">Address</th>
                        <th  style="text-transform: capitalize;">Contact Person</th>
                        <th  style="text-transform: capitalize;">Contact Person's number</th>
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