@extends('layouts.master')
@section('project')
NIES
@endsection
@section('content')
        <div class="page-content">
          <div class="header">
            <h2><strong>Special Events</strong>   </h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li class="active">event records</li>
              </ol>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12">
              <table class="table table-striped p-t-0 data-table" style="border: 1px solid #ccc;">
                <thead>
                  <tr>
                    <th  style="text-transform: capitalize;">S/N</th>
                    <th  style="text-transform: capitalize;">Name</th>
                    <th  style="text-transform: capitalize;">Amount</th>
                    <th  style="text-transform: capitalize;">Event</th>
                    <th  style="text-transform: capitalize;">Status</th>
                  </tr>
                </thead>
                <?php $i = 1; ?>
                <tbody>
                  @foreach($events as $events)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $events->firstname.' '.$events->lastname }}</td>
                    <td>{{ $events->amount }}</td>
                    <td>{{ $events->description }}</td>
                    <td>Approved</td>
                </tr>
                @endforeach
                </tbody>
              </table>
                                </div>
                                
                                </div>
            </div>
          </div>
        </div>



        
       
@endsection