@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
            <h2><strong>Generated Codes</strong></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIES 2022</a></li>
                <li class="active">other Codes</li>
              </ol>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-3">
             <h4 class="width-100p">Update Quantity</h4>
                <form action="{{ route('code.update',$code->id) }}" method="POST">
                @csrf
                @method('PUT')
                    {{ csrf_field() }}
                    <label><small>Category</small></label>
                    <input class="form-control bg-white f-14" value="{{$code->type}}" name="type"  readonly>
                    <label><small>Quantity</small></label>
                    <input type="number" class="form-control bg-white f-14" name="qty" value="{{$code->qty}}" placeholder="Quantity"><br><br>
                    <label><small>Description(Mandate)</small></label>
                    <textarea rows="5" name="status" placeholder="Description(Mandate)" id="message" class="form-control form-white" readonly>{{$code->status}}</textarea>
                    <button type="submit" class="btn btn-primary m-t-20">Update Quantity</button>
                </form>
            </div>
            <div class="col-lg-9">
                <h4 class="width-100p">Generated Codes</h4>
                <!--<table class="table table-striped">-->
                <table class="table table-striped data-table p-t-0" style="border: 1px solid #ccc;">
                    <thead>
                        <tr>
                        <th style="text-transform: capitalize;">S/N</th>
                        <th style="text-transform: capitalize;">Generated Code</th>
                        <th style="text-transform: capitalize;">Category</th>
                        <th style="text-transform: capitalize;">Quantity</th>
                        <th style="text-transform: capitalize;">Actioned By</th>
                        <th style="text-transform: capitalize;">Date</th>
                        <th style="text-transform: capitalize;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($vips as $itm =>$item)
                        <tr class="item-row">
                        <td>{{$itm+1}}</td>
                        <td>{{$item->generated_code}}</td>
                        <td>{{$item->type}}</td>
                        <td>{{$item->qty}}</td>
                        <td>{{$item->name}}</td>
                        <td>{{$item->created_at}}</td>
                        <td><a  href="{{ route('code.edit',$item->id) }}" class="btn btn-transparent btn-warning btn-xs">Edit</a></td>
                        </tr>
                        @endforeach                     
                    </tbody>
                </table>
            </div>
          </div>
        </div>
           @endsection