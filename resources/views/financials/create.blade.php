@extends('layouts.master')

@section('content')
<div class="page-content">
    <div class="header">
        <h2><strong>Add Bank payment</strong></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIPS SUMMIT CONFERENCE</a></li>
                <li class="active">Financials</li>
              </ol>
            </div>
    </div>
    <div class="row m-5">
        <form class="form-horizontal" role="form" action="{{route('transactions.store')}}" method="POST" >
                               {{ csrf_field() }}
                               <div class="row">
                                    <div class="col-sm-6">
                                        <label class="h6">Name</label>
                                        <input type="text" class="form-control form-white" value="{{$temp->firstname.' '.$temp->lastname}}" disabled>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="h6">Category</label>
                                        <input class="form-control form-white" value="{{$temp->type}}" disabled>
                                    </div>
                                </div>
                               <div class="row">
                                    <div class="col-sm-6">
                                        <label class="h6">Tracking Code</label>
                                        <input type="text" class="form-control form-white" name="tracking_code" value="{{$temp->tracking_code}}" required>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="h6">Amount</label>
                                        <input type="number" class="form-control form-white" name="amount"  required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <label class="h6">Receipt Number</label>
                                        <input type="text"  class="form-control form-white" name="receipt" required>
                                        
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="website" class="h6">Currency</label>
                                        <select class="form-control form-white" name="currency">
                                            <option selected=""></option>
                                            <option>USD</option>
                                            <option>NGN</option>
                                            <option>CAD</option>
                                            <option>GBP</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <label for="email" class="h6">Bank</label>
                                        <input type="text" class="form-control form-white" name="bank" required>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="website" class="h6">Confirm Profile</label>
                                        <select class="form-control form-white" name="confirm">
                                            <option selected=""></option>
                                            <option>Yes</option>
                                            <option>No</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <button type="submit" class="btn btn-primary m-t-20">Save</button>
                            </form>
    </div>
@endsection