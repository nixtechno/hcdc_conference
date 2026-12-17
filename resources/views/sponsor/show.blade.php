@extends('layouts.master')

@section('content')
<div class="page-content">
  <div class="header">   
    <div class="row">
      <div class="col-lg-12">
        <h2 class="alert bg-primary">
          <center><strong>{{$sponsor->company_name.' ('.$sponsor->category}})</strong>
        </h2>
      </div>
    </div><br>
    <div class="row">
      <div class="col-lg-2">
        <div class="sidebar-top big-img" style="display: block;">
            <div class="user-image">
              <img src="{{asset('company.png')}}" class="img-responsive img-square">
            </div>
        </div><br>
        {{-- <a href="{{ url('printBadge',$profile->id) }}" class="btn btn-block btn-primary" target="_blank">Print Badge</a> --}}
      </div>
      
      <div class="col-md-10">
                <ul class="nav nav-tabs nav-primary">
                  <li class="active"><a href="#tab5_1" data-toggle="tab">Sponsor/partner's Details</a></li>
                  <li><a href="#tab5_2" data-toggle="tab">Sponsor/Partner's Profiles({{$count}})</a></li>
                  <li><a href="#tab5_3" data-toggle="tab">Add Profiles</a></li>
                  <li><a href="#tab5_4" data-toggle="tab">Bulk Upload</a></li>
                </ul>
                <div class="tab-content">
                  <div class="tab-pane active" id="tab5_1">
                    <div class="row column-seperation">
                            <div class="col-md-6 line-separator">
                              <input class="form-control bg-default f-14" type="text" value="Company Name: {{$sponsor->company_name}}" disabled><br><br>
                              <input class="form-control bg-default f-14" type="text" value="Company Description: {{$sponsor->short_name}}" disabled><br><br>
                              <input class="form-control bg-default f-14" type="text" value="Company Rep: {{$sponsor->cperson}}" disabled><br><br>
                              <input class="form-control bg-default f-14" type="text" value="Sales Rep.: {{$sponsor->sperson}}" disabled><br><br>
                              <input class="form-control bg-default f-14" type="text" value="Company's Address: {{$sponsor->address}}" disabled><br><br>
                            </div>
                            <div class="col-md-6">
                              <input class="form-control bg-default f-14" type="text" value="Short Name: {{$sponsor->short_name}}" disabled><br><br>
                              <input class="form-control bg-default f-14" type="text" value="Sponsorship Category: {{$sponsor->category}}" disabled><br><br>
                              <input class="form-control bg-default f-14" type="text" value="Company Rep. Number: {{$sponsor->cphone_number}}" disabled><br><br>
                              <input class="form-control bg-default f-14" type="text" value="Sales Rep. Number: {{$sponsor->sperson}}" disabled><br><br>
                            </div>
                    </div>
                  </div>
                  <div class="tab-pane p-0" id="tab5_2">
                    <table class="table table-striped p-t-0">
                    <thead>
                      <tr>
                        <th style="text-transform: capitalize;">S/N</th>
                        <th style="text-transform: capitalize;">Full Name</th>
                        <th style="text-transform: capitalize;">Actioned By</th>
                        <th style="text-transform: capitalize;">Date</th>
                      </tr>
                    </thead>
                    <tbody>
                        @foreach ($profiles as $item)
                        <tr>
                            <td>{{$i++}}</td>
                            <td><a href="{{route('profiles.show',$item->id)}}">{{$item->title.' '.$item->firstname.' '.$item->lastname}}</a></td>
                            <td>{{$item->sperson}}</td>
                            <td>{{$item->created_at}}</td>
                        </tr>
                        @endforeach                      
                    </tbody>
                    </table>
                  </div>
                  <div class="tab-pane" id="tab5_3">
                    <div class="row column-seperation">
                      <form action="{{ route('profiles.store') }}" method="POST">
                          {{ csrf_field() }}
                            <div class="col-md-6 line-separator">
                              <label>Type</label>
                              <select name="type" class="form-control">
                                            <option></option>
                                            <option>STAFF</option>
                                            <option>ATTENDEE</option>
                                            <option>Exhibitor</option>
                                            <option>SPEAKER</option>
                                            <option>Sponsor</option>
                                            <option>VIP</option>
                                            <option>Delegate</option>
                                            <option>MEDIA</option>
                                            <option>Visitor</option>
                                            <option>BA Crew</option>
                                            <option>Supplier</option>
                                            <option>Executive Host</option>
                                            <option>GUEST</option>
                                            <option>SUPPORT</option>
                                            <option>RAPPORTEUR</option>
                                            <option>SECURITY</option>
                                            <option>Medic</option>
                                            <option>GUEST</option>
                                            <option>JOURNALIST</option>
                                            <option>HEALTH &amp; SAFETY MARSHAL</option>
                                        </select>
                              <label>First Name</label>
                              <input class="form-control bg-default f-14" type="text" name="firstname" ><br><br>
                              <label>Email</label>
                              <input class="form-control bg-default f-14" type="text" name="email"><br><br>
                              <label>Organisation</label>
                              <input class="form-control bg-default f-14" type="text" name="organisation" value="{{$sponsor->company_name}}" disabled><br><br>
                            </div>
                            <div class="col-md-6">
                              <label>Title</label>
                              <select class="form-control" name="title">
                                            <option></option>
                                            <option>Mrs</option>
                                            <option>Ms</option>
                                            <option>Mr</option>
                                            <option>Dr</option>
                                            <option>Professor</option>
                                            <option>Dame</option>
                                            <option>Sir</option>
                                            <option>Other</option>
                                        </select>
                              <label>lastname</label>
                              <input class="form-control bg-default f-14" type="text" name="lastname"><br><br>
                              <label>Contact Number</label>
                              <input class="form-control bg-default f-14" type="text" name="contactnumber"><br><br>
                              <label>Position</label>
                              <input class="form-control bg-default f-14" type="text" name="position"><br><br>
                              <input type="hidden" value="{{$sponsor->id}}" name="sponsor_id">
                            </div>
                            <center><button type="submit" class="btn btn-primary btn-lg">Save</button></center>
                      </form>
                    </div>
                  </div>
                  <div class="tab-pane" id="tab5_4">
                    <div class="row">
                            <form class="form-horizontal" role="form" action="{{ route('import') }}" method="POST" enctype="multipart/form-data">
                             {{ csrf_field() }}
                             <div class="row">
                                <div class="col-sm-2"></div>
                                <div class="col-sm-8">
                                     @csrf
                                    <input type="hidden" value="{{$sponsor->id}}" name="sponsor_id">
                                    <label class="h6">upload csv</label>
                                    <input class="form-control" name="file" type="file">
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
</div>
@endsection