@extends('layouts.master')

@section('content')
<div class="page-content">
    <div class="header">
        <h2><strong>Sponsor/Partner - create</strong></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIES SUMMIT CONFERENCE</a></li>
                <li class="active">Sponsors/Partners</li>
              </ol>
            </div>
    </div>
    <div class="row m-5">
        <form class="form-horizontal" role="form" action="{{route('sponsors.store')}}" method="POST" >
                               {{ csrf_field() }}
                               <div class="row">
                                    <div class="col-sm-6">
                                        <label for="website" class="h6">Company Name</label>
                                        <input type="text" id="firstname" class="form-control form-white" name="company_name">
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="firstname" class="h6">Short Name</label>
                                        <input type="text" id="firstname" class="form-control form-white" name="short_name">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <label for="firstname" class="h6">Category</label>
                                        <select class="form-control form-white" name="category">
                                            <option selected=""></option>
                                            <option>Diamond</option>
                                            <option>Platinum</option>
                                            <option>Gold</option>
                                            <option>Silver</option>
                                            <option>Bronze</option>
                                            <option>Associate</option>
                                            <option>Partner</option>
                                            <option>Not Specified</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="lastname" class="h6">Address</label>
                                        <input type="text"  class="form-control form-white" name="address">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <label for="website" class="h6">Client Rep.</label>
                                        <input type="text" id="email" class="form-control form-white" name="cperson">
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="email" class="h6">Client Rep. Mobile Number</label>
                                        <input type="text" id="email" class="form-control form-white" name="cphone_number">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <label for="website" class="h6">Sales Rep.</label>
                                        <input type="text" id="email" class="form-control form-white" name="sperson">
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="email" class="h6">Sales Rep. Mobile Number</label>
                                        <input type="text" id="email" class="form-control form-white" name="sphone_number">
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="website" class="h6">Description</label>
                                        <textarea class="form-control form-white" name="description"></textarea>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary m-t-20">Save</button>
                            </form>
    </div>
@endsection