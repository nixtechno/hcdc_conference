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
             <h4 class="width-100p">Generate Code</h4>
                <form action="{{route('code.store')}}" method="POST"/>
                    {{ csrf_field() }}
                    <label><small>Select Category</small></label>
                    <select class="form-control form-white f-14" name="type">
                        <option>VIP</option>
                        <option>SPEAKER</option>
                        <option>DELEGATE</option>
                        <option>DIPLOMAT</option>
                        <option>GUEST</option>
                        <option>MEDIA</option>
                        <option>VISITOR</option>
                        <option>EXHIBITOR</option>
                        <option>NIGERIAN GAS ASSOCIATION</option>
                    </select>
                    <label><small>Quantity</small></label>
                    <input type="number" class="form-control bg-white f-14" name="qty" placeholder="Quantity"><br><br>
                    <label><small>Description(Mandate)</small></label>
                    <textarea rows="5" name="status" placeholder="Description(Mandate)" id="message" class="form-control form-white" required=""></textarea>
                    <button type="submit" class="btn btn-primary m-t-20">Generate</button>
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