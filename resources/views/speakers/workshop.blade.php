@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
            <h2><strong class="m-10">Workshop Speaker Confirmation</strong></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIES 2022</a></li>
                <li>Profiles</li>
                <li class="active">Pending</li>
              </ol>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12">
                  
                    <table class="table table-striped data-table p-t-0" style="border: 1px solid #ccc;">
                    <thead>
                      <tr>
                        <th style="width:" class="unseen text-center">#</th>
                        <th  style="text-transform: capitalize;">Full Name</th>
                        <th  style="text-transform: capitalize;">Category</th>
                        <th  style="text-transform: capitalize;">Tracking Code</th>
                        <th  style="text-transform: capitalize;">Email</th>
                        <th  style="text-transform: capitalize;">Date</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php $i =1;?>
                       
                      @foreach ($data as $item)
                      <tr>
                        <td class="delete-wprs">
                           {{$i++}}
                        </td>
                        <td class="effect-layla">
                          <form action="{{ route('move') }}" method="POST" id='sub{{$item->id}}'>
                          @csrf
                          @method('POST')
                          <input type="hidden" value="{{$item->tracking_code}}" name="code_gen">
                          </form>
                          <span>{{$item->title.' '.$item->firstname.' '.$item->lastname}}</span>
                          <p class="width-100p">
                            <small>
                                <a href="#" onclick="document.getElementById('sub{{$item->id}}').submit()" class="c-red">Confirm Speaker</a>
                            </small>
                          </p>
                        </td>
                        <td>{{$item->type}}</td>
                        <td>{{$item->tracking_code}}</td>
                        <td>{{$item->email}}</td>
                        <td><p> Created <br>{{$item->created_at}}</p></td>
                      </tr>
                      @endforeach
                      
                    </tbody>
                    <tfoot>
                        <tr>
                        <th style="width:" class="unseen text-center">#</th>
                        <th  style="text-transform: capitalize;">Full Name</th>
                        <th  style="text-transform: capitalize;">Category</th>
                        <th  style="text-transform: capitalize;">Tracking</th>
                        <th  style="text-transform: capitalize;">Email</th>
                        <th  style="text-transform: capitalize;">Date</th>
                      </tr>
                    </tfoot>
                  </table>
                  {{ $data->links() }}
    
                <!-- </div> -->
              <!-- </div> -->
            </div>
          </div>
        </div>

           @endsection