@extends('layouts.master')
@section('content')
<div class="page-content">
    <div class="header">
        <h2><strong>Profiles - create</strong></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li class="active">Profiles</li>
              </ol>
            </div>
    </div>
    <div class="row">
        <div class="col-sm-7"><br>
            <div class="panel">
                    <div class="panel-content">
                      <ul class="nav nav-tabs nav-primary">
                        <li class="active"><a href="#tab2_1" data-toggle="tab" aria-expanded="true"><i class="icon-user"></i> Single Profile</a></li>
                        <li class=""><a href="#tab2_2" data-toggle="tab" aria-expanded="false"><i class="icon-cloud"></i> Upload Profiles</a></li>
                      </ul>
                      <div class="tab-content">
                        <div class="tab-pane fade active in" id="tab2_1">
                          <div class="row">
                            <form class="form-horizontal" role="form" action="{{route('profiles.store')}}" method="POST"  enctype="multipart/form-data">
                               @csrf
                               <div class="row">
                                    <div class="col-sm-6">
                                        <label for="website" class="h6">Type</label>
                                        <select name="type" class="form-control form-white" name="type">
                                            <option selected=""></option>
                                            <option>AD HOC</option>
                                            <option>ATTENDEE</option>
                                            <option>BREVITY ANDERSON</option>
                                            <option>BRANDING TEAM</option>
                                            <option>DELEGATE</option>
                                            <option>DIPLOMAT</option>
                                            <option>EXECUTIVE HOST</option>
                                            <option>EXHIBITOR</option>
                                            <option>GUEST</option>
                                            <option>HEALTH & SAFETY MARSHAL</option>
                                            <option>JOURNALIST</option>
                                            <option>LIVE BROADCAST TEAM</option>
                                            <option>LOC</option>
                                            <option>MEDIA</option>
                                            <option>MEDIC</option>
                                            <option>PROTOCOL</option>
                                            <option>RAPPORTEUR</option>
                                            <option>SECURITY</option>
                                            <option>SHELL MEDICAL TEAM</option>
                                            <option>SPECIAL GUEST</option>
                                            <option>SPONSOR</option>
                                            <option>SPEAKER</option>
                                            <option>STAFF</option>
                                            <option>SUPPLIER</option>
                                            <option>SUPPORT</option>
                                            <option>TEAM</option>
                                            <option>TECHNICAL SUPPORT</option>
                                            <option>VENDOR</option>
                                            <option>VIP</option>
                                            <option>VISITOR</option>
                                            <option>VIRTUAL ATTENDEE</option>
                                            <option>WORKSHOP TEAM</option>

                                        </select>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="title" class="h6">Title</label>
                                         <input type="text" id="title" class="form-control form-white" name="title">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <label for="firstname" class="h6">First Name</label>
                                        <input type="text" id="firstname" class="form-control form-white" name="firstname">
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="lastname" class="h6">Last Name</label>
                                        <input type="text" id="lastname" class="form-control form-white" name="lastname">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <label for="email" class="h6">E-mail</label>
                                        <input type="text" id="email" class="form-control form-white" name="email">
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="website" class="h6">Contact Number</label>
                                        <input type="text" id="email" class="form-control form-white" name="contactnumber">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <label for="email" class="h6">Organisation</label>
                                        <input type="text" id="email" class="form-control form-white" name="organisation">
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="website" class="h6">Position</label>
                                        <input type="text" id="website" class="form-control form-white" name="position">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <label for="email" class="h6">Picture</label>
                                        {{-- <input type="file" id="email" class="form-control form-white" name="passport"> --}}
                                        <input type="file" name="passport" id="fileToUpload" class="form-control form-white">
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="firstname" class="h6">Activate</label>
                                        <select class="form-control form-white" name="approval">
                                            <option value="0">NO</option>
                                            <option value="1">YES</option>
                                        </select>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary m-t-20">Save Profile</button>
                            </form>
                          </div>
                        </div>
                        <div class="tab-pane fade" id="tab2_2">
                          <div class="row">
                            <form class="form-horizontal" role="form" action="{{ route('import') }}" method="POST" enctype="multipart/form-data">
                             {{ csrf_field() }}
                             <div class="row">
                                <div class="col-sm-2"></div>
                                <div class="col-sm-8">
                                     @csrf
                                     <label class="h6">Activate</label>
                                    <select class="form-control" name="approval">
                                            <option value="0">NO</option>
                                            <option value="1">YES</option>
                                        </select>
                                    
                                    <input type='hidden' name='sponsor_id' value='10001'>
                                    <label class="h6">upload csv</label>
                                    <input class="form-control" name="file" type="file"><br>
                                    <a href="{{asset('profiles.xlsx')}}" download>download profiles template</a>
                                    <center><button type="submit" class="btn btn-primary m-t-20">Save Profiles</button></center>
                                </div>
                                <div class="col-sm-2"></div>
                             </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>

            
            </div>
            <div class="col-sm-5">
              <div class="additional">
                <h3 class="alert bg-primary">Recent Profiles</h3>
                <table class="table">
                    <thead>
                      {{-- <tr>
                        <th style="width:65px" class="unseen text-center"></th>
                        <th class="text-left">Name</th>
                        <th style="width:145px" class="text-right">Created</th>
                      </tr> --}}
                    </thead>
                    <tbody>
                        @foreach ($profiles as $item)
                      <tr class="item-row">
                        {{-- <td class="delete-wpr">
                        </td> --}}
                        <td>
                          <div class="text-primary">
                            <p><small><i class="glyphicon glyphicon-user"></i>&nbsp;{{$item->firstname.' '.$item->lastname}}</small></p>
                          </div>
                        </td>
                        <td>
                          <p class="text-right">{{ Carbon\Carbon::parse($item->created_at)->diffForHumans()}}</p>
                        </td>
                      </tr>
                      @endforeach
                    </tbody>
                  </table>
              </div>
            </div>
          </div>
            </div>
          </div>
        </div>
           @endsection
