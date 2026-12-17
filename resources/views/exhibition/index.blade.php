@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
            <h2><strong>Bookings</strong></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIPS SUMMIT CONFERENCE</a></li>
                <li class="active">Sponsors</li>
              </ol>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12">
                  <p class="width-100p"><a href="#">All(1) </a> | <a href="#">Published(1) </a> | <a href="#"> Trash(0)</a></p>
                  <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                          <select class="form-control form-white" data-style="white" data-placeholder="Select a country...">
                            <option value="USA">Bulk Action</option>
                          </select>
                        </div>
                    </div>
                    <div class="col-md-2 m-b-0">
                        <div class="form-group">
                          <button type="button" class="btn btn-primary btn-transparent m-b-0">Apply</button>
                        </div>
                    </div>
                  </div>
                  <table class="table table-striped p-t-0" style="border: 1px solid #ccc;">
                    <thead>
                      <tr>
                        <th style="width:" class="unseen text-center"><input type="checkbox"></th>
                        <th style="text-transform: capitalize;">Title</th>
                        <th style="text-transform: capitalize;">Author</th>
                        <th style="text-transform: capitalize;">Categories</th>
                        <th style="text-transform: capitalize;">Tags</th>
                        <th><i class="glyphicon glyphicon-comment"></i></th>
                        <th  style="text-transform: capitalize;">Date</th>
                      </tr>
                    </thead>
                    <tbody>
                      {{-- <tr class="item-row">
                        <td class="delete-wpr">
                          <p class="qty text-center"><input type="checkbox"></p>
                        </td>
                        <td class="effect-layla">
                          <div class="text-primary">
                            <p><strong>Hello World</strong></p>
                          </div>
                          <p class="width-100p"><small><a href="#">Edit</a> | <a href="#" style="color: red">Trash</a> | <a href="#">View</a></small></p>
                        </td>
                        <td class="text-primary">admin</td>
                        <td class="text-primary">Uncategorized</td>
                        <td class="text-primary"><span aria-hidden="true">____</span></td>
                        <td><i class="glyphicon glyphicon-comment">1</i></td>
                        <td><p> Published <br>2020/12/24 at 6:00 am</p></td>
                      </tr> --}}
                      <tr class="item-row">
                        <td valign="top" colspan="7" class="">
                            <div align="center"><center>No data available in table</center><br> <br>
                                <center><img src="{{asset('addnewitem.svg')}}" width="150"></center><br><br>
                            <div>
                        </td>
                      </tr>                      
                    </tbody>
                    <tfoot>
                     <tr>
                        <th style="width:" class="unseen text-center"><input type="checkbox"></th>
                        <th  style="text-transform: capitalize;">Title</th>
                        <th  style="text-transform: capitalize;">Author</th>
                        <th  style="text-transform: capitalize;">Categories</th>
                        <th  style="text-transform: capitalize;">Tags</th>
                        <th><i class="glyphicon glyphicon-comment"></i></th>
                        <th  style="text-transform: capitalize;">Date</th>
                      </tr>
                    </tfoot>
                  </table>
                <!-- </div> -->
              <!-- </div> -->
            </div>
          </div>
        </div>
           @endsection