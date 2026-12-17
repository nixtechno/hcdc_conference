@extends('layouts.onsite')

@section('content')
<div class="page-content">
    <div class="header">
      <h2><strong class="m-10">Badge Printing & Management</strong></h2>
    </div>
    
    <div class="row">
        <div class="col-md-10">
            <div class="panel">
                <div class="panel-content">
                    <div class="nav nav-tabs">
                        <ul class="nav nav-tabs nav-red">
                          <li class="active"><a href="#tab3_1" data-toggle="tab">Scan to Collect Badge</a></li>
                        </ul>
                        <div class="tab-content">
                          <div class="tab-pane active in" id="tab3_1">
                              <a href="#"><div class="col-sm-2">
                                  <image class="" src="{{asset('scan.png')}}" height="100">
                              </div>
                              <div class="col-sm-10">
                                    <form method="post" action="{{route('certifybadge')}}" id="form-ui" class="form-horizontal" role="form">
                                        {{ csrf_field() }}
                                        <div class="append-icon">
                                          <input type="password" name="search" id="finderscan" class="form-control form-white input-lg" placeholder="Click to Scan" autofocus>
                                          <i class="icon-magnifier"></i><br><br><br>
                                          <!--<div id="scan_res" style="margin-bottom: 15px"></div>-->
                                           @isset($error)
                                            <h1 class="bg-primary">Invalid Profile</h1>
                                           @endisset
                                        </div>
                                    </form>
                              </div></a>
                          </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
