@extends('layouts.master')

@section('content')
<div class="page-content">
    <div class="header">
        <h2><strong>Profiles - create</strong></h2>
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
                      
                      <div class="tab-content">
                        <div class="tab-pane fade active in" id="tab2_1">
                          <div class="row">
                            <form class="form-horizontal" role="form" action="{{route('profiles.store')}}" method="POST" >
                               {{ csrf_field() }}
                               <div class="row">
                                    <div class="col-sm-12">
                                        <label for="website" class="h6">Type</label>
                                        <select name="type" class="form-control form-white" name="type">
                                            <option selected=""></option>
                                            <option value="1">STAFF</option>
                                            <option value="2">ATTENDEE</option>
                                            <option value="3">Exhibitor</option>
                                            <option value="4">SPEAKER</option>
                                            <option value="5">Sponsor</option>
                                            <option value="6">VIP</option>
                                            <option value="7">Delegate</option>
                                            <option value="8">MEDIA</option>
                                            <option value="9">Visitor</option>
                                            <option value="VIRTUAL ATTENDEE">VIRTUAL ATTENDEE</option>
                                            <option value="10">BA Crew</option>
                                            <option value="11">Supplier</option>
                                            <option value="12">Executive Host</option>
                                            <option value="13">GUEST</option>
                                            <option value="14">SUPPORT</option>
                                            <option value="15">RAPPORTEUR</option>
                                            <option value="16">SECURITY</option>
                                            <option value="17">Medic</option>
                                            <option value="18">GUEST</option>
                                            <option value="19">JOURNALIST</option>
                                            <option value="20">HEALTH &amp; SAFETY MARSHAL</option>
                                        </select>
                                    </div>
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
                                <button type="submit" class="btn btn-primary m-t-20">Save Profile</button>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>

            
            </div>
          </div>
            </div>
          </div>
        </div>
           @endsection
