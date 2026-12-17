@extends('layouts.master')

@section('content')
<div class="page-content">
  <div class="header">   
    <div class="row">
      <div class="col-lg-12">
        <h2 class="alert bg-primary">
          <center><strong>Generate Sponsor/Partner's Access Code/Privileges</strong></center>
        </h2>
      </div>
    </div><br>
  </div>
  <div class="row">  <form action="{{route('privilege')}}" method="POST"/>{{ csrf_field() }}
                      <div class="col-md-12">
                          <div class="row">
                              <div class="col-md-2"></div>
                              <div class="col-md-8">
                                  <select name="sponsor_id" class="form-control form-white" required>
                                    <option value="">Select Sponsor/Partner</option>
                                    @foreach($sponsors as $spons)
                                    <option value="{{$spons->id}}">{{$spons->company_name}}</option>
                                    @endforeach
                                  </select>
                              </div>
                              <div class="col-md-2"></div>
                          </div>
                        
                        
                        <br>
                        <table class="table table-striped table-bordered">
                          <thead>
                            <tr>
                              <th style="text-transform: capitalize;">Privileges</th>
                              <th style="text-transform: capitalize;" width="1%">Access</th>
                              <th style="text-transform: capitalize;">Privileges</th>
                              <th style="text-transform: capitalize;" width="10">Access</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                                <td>Company Logo</td>
                                <td width="1%"><input type="checkbox" name="company_logo"  required /></td>
                                <td>VIP</td>
                                <td width="8%"><input type="number" name="vip" class="form-control" /></td>
                            </tr>
                            <tr>
                                
                                <td>Company Profile</td>
                                <td width="1%"><input type="checkbox" name="company_profile" /></td>
                                <td>SPEAKER</td>
                                <td width="8%"><input type="number" name="speaker" class="form-control" /></td>
                            </tr>
                            <tr>
                                <td>Agreements</td>
                                <td width="10%"><input type="checkbox" name="agreement" /></td>
                                <td>EXHIBITOR</td>
                                <td width="8%"><input type="number" name="exhibitor" class="form-control" /></td>
                            </tr>
                            <tr>
                                <td>Video Update</td>
                                <td width="10%"><input type="checkbox" name="video_update" /></td>
                                <td>MEDIA</td>
                                <td width="8%"><input type="number" name="media" class="form-control" /></td>
                            </tr>
                            <tr>
                                <td>CEO Bio</td>
                                <td width="10%"><input type="checkbox" name="ceo_bio" /></td>
                                <td>DELEGATE</td>
                                <td width="8%"><input type="number" name="delegate" class="form-control" /></td>
                            </tr>
                            <tr>
                                <td>Advert Design</td>
                                <td width="10%"><input class="form-control" type="checkbox" name="advert_design" /></td>
                                <td>VISITOR</td>
                                <td width="8%"><input type="number" class="form-control" name="visitor"/></td>
                            </tr>
                            <tr>
                                <td>Payment Evidence</td>
                                <td width="10%"><input type="checkbox" name="evidence_payment" /></td>
                                <td></td>
                                <td width="8%"></td>
                            </tr>
                          </tbody>
                        </table>
                        <center> <button type="submit" class="btn btn-danger m-t-20">Generate Code</button> </center>
                        </form>
                      </div>
                    </div>
</div>
<script src="{{asset('assets/plugins/typed/typed.js')}}"></script>
@endsection