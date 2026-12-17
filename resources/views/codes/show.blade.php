@extends('layouts.master')

@section('content')
<div class="page-content">
  <div class="header">   
    <div class="row">
      <div class="col-lg-12">
        <h2 class="alert bg-primary">
          <center><strong>{{$qb->company_name}}</strong></center>
        </h2>
      </div>
    </div><br>
  </div>
  <div class="row">  
                      <div class="col-md-12">
                          <div class="row">
                              <div class="col-md-2"></div>
                              <div class="col-md-8">
                                  
                              </div>
                              <div class="col-md-2"></div>
                          </div>
                        
                        
                        <br>
                        <form action="{{route('updateSpns')}}" method="POST">{{ csrf_field() }}
                        <input type="hidden" value="{{$qb->id}}" name="id">
                        <table class="table table-striped table-bordered">
                          <thead>
                            <tr>
                              <th style="text-transform: capitalize;">Privileges</th>
                              <th style="text-transform: capitalize;" width="5%">Access</th>
                              <th style="text-transform: capitalize;">Privileges</th>
                              <th style="text-transform: capitalize;" width="15%">Access</th>
                               <th style="text-transform: capitalize;" width="15%">Add Extra Pass</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                                <td>Company Logo</td>
                                <td><input type="checkbox" name="company_logo"   <?php if(($qb->company_logo)==null){echo'';}else{echo'checked';}?>></td>
                                <td>VIP</td>
                                <td><input type="number" name="vip" disabled class="form-control" value="{{$qb->vip}}" /></td>
                                 <td><input type="number" name="extravip" class="form-control" value="0" /></td>
                            </tr>
                            <tr>
                                
                                <td>Company Profile</td>
                                <td><input 
                                
                                type="checkbox" 
                                name="company_profile"  
                                value="{{$qb->company_profile}}" 
                                
                                {{ ($qb->company_profile) == 'on' ? "checked" : "" }}>
                                
                                </td>
                                <td>SPEAKER</td>
                                <td><input type="number" name="speaker" disabled class="form-control" value="{{$qb->speaker}}" /></td>
                                <td><input type="number" name="extraspeaker" class="form-control" value="0" /></td>
                            </tr>
                            <tr>
                                <td>Agreements</td>
                                <td><input type="checkbox" name="agreement"  {{ ($qb->agreement) == null ? "" : "checked" }}></td>
                                <td>EXHIBITOR</td>
                                <td><input type="number" disabled name="exhibitor" disabled class="form-control" value="{{$qb->exhibitor}}" /></td>
                                <td><input type="number" name="extraexhibitor" class="form-control" value="0" /></td>
                            </tr>
                            <tr>
                                <td>Video Update</td>
                                <td><input type="checkbox" name="video_update"  {{ ($qb->video_update) == null ? "" : "checked" }}></td>
                                <td>MEDIA</td>
                                <td><input type="number" name="media" disabled class="form-control" value="{{$qb->media}}" /></td>
                                  <td><input type="number" name="extramedia"  class="form-control" value="0" /></td>
                            </tr>
                            <tr>
                                <td>CEO Bio</td>
                                <td><input type="checkbox" name="ceo_bio" {{ ($qb->ceo_bio) == null ? "" : "checked" }}></td>
                                <td>DELEGATE</td>
                                <td><input type="number" name="delegate" disabled class="form-control" value="{{$qb->delegate}}" /></td>
                                <td><input type="number" name="extradelegate" class="form-control" value="0"  /></td>
                            </tr>
                            <tr>
                                <td>Advert Design</td>
                                <td><input class="form-control" type="checkbox" name="advert_design" {{ ($qb->advert_design) == null ? "" : "checked" }}/></td>
                                <td>VISITOR</td>
                                <td><input type="number" class="form-control" disabled name="visitor" value="{{$qb->visitor}}" /></td>
                                  <td><input type="number" class="form-control" name="extravisitor" value="0" /></td>
                            </tr>
                            <tr>
                                <td>Payment Evidence</td>
                                <td><input type="checkbox" name="evidence_payment" {{ ($qb->evidence_payment) == null ? "" : "checked" }}></td>
                                <td></td>
                                <td></td>
                            </tr>
                          </tbody>
                        </table>
                        <center><button class="btn brn-danger btn-warning">UPDATE</button></center>
                        </form>
                        
                      </div>
                    </div>
</div>
<script src="{{asset('assets/plugins/typed/typed.js')}}"></script>
@endsection