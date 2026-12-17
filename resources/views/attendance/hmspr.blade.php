@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIES 2023</a></li>
                <li class="active">Attendance</li>
              </ol>
            </div>
            <div class="col-md-12 p-t-0">
              <div class="row">
                <div class="col-md-12">
                  
                  
                </div>
              </div>
              <div class="row">
                <div class="col-md-12"><br><br><br><br>
                  
                  <table class="table">
                    <thead>
                      <tr>
                        <th style="width:65px" class="unseen text-center">#</th>
                        <th class="text-left">DESCRIPTION</th>
                        <th style="width:95px" class="text-right">TOTAL</th>
                      </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1;?>
                        @foreach ($data as $fe => $item)
                            <tr class="item-row">
                        <td class="delete-wpr">
                          <p class="qty text-center">{{$i++}}</p>
                        </td>
                        <td>
                          <div class="">
                            <p><strong>{{$fe}}</strong></p>
                          </div>
                        </td>
                        <td class="text-right price">{{$item}}</td>
                      </tr>
                        @endforeach
                      <tr>
                        <td></td>
                        <td class="text-right"><strong>Total</strong></td>
                        <td class="text-right"><strong>{{$count}}</strong></td>
                      </tr>
                    </tbody>
                  {{-- </table><br><a href="{{ route('pdfview',['download'=>'pdf']) }}">Download PDF</a> --}}
                </div>
              </div>
            </div>
</div>
</div>
@endsection