@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
            <h2><strong class="m-10">Profiles</strong> <a href="{{url('profiles/create')}}" class="btn btn-dark btn-square m-b-0">New</a></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIPS SUMMIT CONFERENCE</a></li>
                <li class="active">Profiles</li>
              </ol>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12">
                  <p class="width-100p"><a href="#">All ({{$all}}) </a>  |  <a href="#">Active Barcodes (0) </a> | <a href="#"> Trash (0)</a></p>
                  
                  <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                          <select class="form-control form-white" data-style="white" data-placeholder="Select a country...">
                            <option value="USA">Bulk Action</option>
                          </select>
                        </div>
                    </div>
                    <div class="col-md-1 m-b-0">
                        <div class="form-group">
                          <button type="button" class="form-control btn btn-primary btn-transparent m-b-0">Apply</button>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                          <select class="form-control form-white" data-style="white" data-placeholder="Select a country...">
                            <option value="USA">All Dates</option>
                          </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                          <select class="form-control form-white" data-style="white" data-placeholder="Select a country...">
                            <option value="USA">All Profile Types</option>
                          </select>
                        </div>
                    </div>
                    <div class="col-md-1 m-b-0">
                        <div class="form-group">
                          <button type="button" class="form-control btn btn-primary btn-transparent m-b-0">Filter</button>
                        </div>
                    </div>
                  </div>
                  <table class="table table-striped p-t-0" style="border: 1px solid #ccc;">
                    <thead>
                      <tr>
                        <th style="width:" class="unseen text-center"><input type="checkbox"></th>
                        <th  style="text-transform: capitalize;">Name</th>
                        <th  style="text-transform: capitalize;">Type</th>
                        <th  style="text-transform: capitalize;">Date</th>
                        <th  style="text-transform: capitalize;">Status</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($profiles as $item)
                      <tr class="item-row">
                        <td class="delete-wpr">
                          <p class="qty text-center"><input type="checkbox"></p>
                        </td>
                        <td class="effect-layla">
                            <p>{{$item->firstname.' '.$item->lastname}}</p>
                          <p class="width-100p"><small><a href="#">Edit</a> | <a href="#" class="c-red">Trash</a> | <a href="#">View</a></small></p>
                        </td>
                        <td class="text-primary">
                          <?php $tt = $item->type; if ($tt == 1) { echo 'Staff'; }elseif ($tt == 2) { echo 'Attendee'; }elseif ($tt == 3) { echo 'Exhibitor'; }elseif ($tt == 4) { echo 'Speaker'; }elseif ($tt == 5) { echo 'Sponsor'; }elseif ($tt == 6) { echo 'VIP'; }elseif ($tt == 7) { echo 'Delegate'; }elseif ($tt == 8) { echo 'Media'; }elseif ($tt == 9) { echo 'Visitor'; }elseif ($tt == 10) { echo 'BA Crew'; }elseif ($tt == 11) { echo 'Supplier'; }elseif ($tt == 12) { echo 'Executive Host'; }elseif ($tt == 13) { echo 'Guest'; }elseif ($tt == 14) { echo 'Support'; }elseif ($tt == 15) { echo 'Rapporteur'; }elseif ($tt == 16) { echo 'Security'; }elseif ($tt == 17) { echo 'Medic'; }elseif ($tt == 18) { echo 'Journalist'; }else{ echo 'Health & Safety Marshal'; }?></td>
                        <td><p> Created at <br>{{$item->created_at}}</p></td>
                        <td><i class="glyphicon glyphicon-print c-default"></i>&nbsp;&nbsp;<i class="glyphicon glyphicon-comment c-default"></i>&nbsp;&nbsp;<i class="glyphicon glyphicon-qrcode c-default"></i></td>
                      </tr>
                      {{-- <tr class="item-row">
                        <td valign="top" colspan="7" class="">
                            <div align="center"><center>No data available in table</center><br> <br>
                                <center><img src="{{asset('addnewitem.svg')}}" width="150"></center><br><br>
                            <div>
                        </td>
                      </tr>                       --}}
                      @endforeach
                    </tbody>
                    <tfoot>
                     <tr>
                        {{-- <th style="width:" class="unseen text-center"><input type="checkbox"></th>
                        <th  style="text-transform: capitalize;">Name</th>
                        <th  style="text-transform: capitalize;">Type</th> --}}
                        <th colspan="5">{!!$profiles->links() !!}</th>
                        {{-- <th  style="text-transform: capitalize;">Date</th> --}}
                      </tr>
                    </tfoot>
                  </table>
                <!-- </div> -->
              <!-- </div> -->
            </div>
          </div>
        </div>
           @endsection