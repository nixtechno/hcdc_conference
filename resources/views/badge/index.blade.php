@extends('layouts.master')

@section('content')
<div class="page-content">
    <div class="header">
        <h2><strong>Badges</strong></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIPS SUMMIT CONFERENCE</a></li>
                <li class="active">Profiles</li>
              </ol>
            </div>
    </div>
    <div class="row">
        <div class="col-sm-7"><br>
            <div class="panel">
                    <div class="panel-content">
                      <ul class="nav nav-tabs nav-primary">
                        <li class="active"><a href="#tab2_1" data-toggle="tab" aria-expanded="true"><i class="icon-user"></i>Badges</a></li>
                        <li class=""><a href="#tab2_2" data-toggle="tab" aria-expanded="false"><i class="icon-cloud"></i> Create Badges</a></li>
                      </ul>
                      <div class="tab-content">
                        <div class="tab-pane fade active in" id="tab2_1">
                          <div class="row">
                            <div class="col-lg-12">
                  <table class="table table-striped p-t-0" style="">
                    <thead>
                      <tr>
                        <th  style="text-transform: capitalize;"></th>
                        <th  style="text-transform: capitalize;">Name</th>
                        <th  style="text-transform: capitalize;">Categories</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td></td>
                        <td>
                          {!! QrCode::size(250)->generate('kingsley David Jacob'); !!}
                        </td>
                        <td></td>
                      </tr>
                      {{-- <tr class="item-row">
                        <td valign="top" colspan="3" class="">
                            <div align="center"><center>No data available in table</center><br> <br>
                                <center><img src="{{asset('addnewitem.svg')}}" width="150"></center><br><br>
                            <div>
                        </td>
                      </tr>                       --}}
                    </tbody>
                  </table>
                <!-- </div> -->
              <!-- </div> -->
            </div>
                          </div>
                        </div>
                        <div class="tab-pane fade" id="tab2_2">
                          <div class="row">
                            <form class="form-horizontal" role="form" action="{{route('profiles.store')}}" method="POST" >
                               {{ csrf_field() }}
                               <div class="row">
                                    <div class="col-sm-6">
                                        <label for="firstname" class="h6">Title</label>
                                        <select class="form-control form-white" name="title">
                                            <option selected=""></option>
                                            <option>Mrs</option>
                                            <option>Ms</option>
                                            <option>Mr</option>
                                            <option>Dr</option>
                                            <option>Professor</option>
                                            <option>Dame</option>
                                            <option>Sir</option>
                                            <option>Other</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="website" class="h6">Type</label>
                                        <select name="type" class="form-control form-white" name="type">
                                            <option selected=""></option>
                                        </select>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary m-t-20">Create Badge</button>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>

            
            </div>
            <div class="col-sm-5">
              <div class="additional">
                <h3 class="alert bg-primary">Recent Badges</h3>
                <table class="table">
                    <thead>
                      {{-- <tr>
                        <th style="width:65px" class="unseen text-center"></th>
                        <th class="text-left">Name</th>
                        <th style="width:145px" class="text-right">Created</th>
                      </tr> --}}
                    </thead>
                    <tbody>
                        {{-- @foreach ($profiles as $item)
                      <tr class="item-row">
                        <td>
                          <div class="text-primary">
                            <p><small><i class="glyphicon glyphicon-user"></i>&nbsp;{{$item->firstname.' '.$item->lastname}}</small></p>
                          </div>
                        </td>
                        <td>
                          <p class="text-right">{{$item->created_at}}</p>
                        </td>
                      </tr>
                      @endforeach --}}
                    </tbody>
                  </table>
              </div>
            </div>
          </div>
            </div>
          </div>
        </div>
           @endsection