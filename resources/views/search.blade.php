@extends('layouts.master')

@section('content')
<div class="page-content">
  <div class="header">   
    
    <div class="row">
      <div class="col-md-12">
        <div class="panel maximized">
                <div class="panel-header panel-controls">
                  <h3><i class="icon-bulb"></i> Reports</strong></h3>
                </div>
                <div class="panel-content">
                  <div class="row">
                    <div class="col-md-10 col-md-offset-1">
                      <div class="panel-group panel-accordion" id="accordion">
                        <div class="panel dark-accordion">
                          <div class="panel-heading">
                            <h4>
                              <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
                              All Attendance Reports
                              </a>
                            </h4>
                          </div>
                          <div id="collapseOne" class="panel-collapse collapse">
                            <div class="panel-body">
                                <div class="form-group">
                                    <label class="form-label">Range Selection</label>
                                    <div class="input-daterange input-group" id="datepicker">
                                    <input type="text" class="input-sm form-white form-control" name="start" placeholder="Beginning...">
                                    <span class="input-group-addon">to</span>
                                    <input type="text" class="input-sm form-white form-control" name="end" placeholder="Ending...">
                                </div>
                            </div>
                          </div>
                        </div>
                        <div class="panel panel-default">
                          <div class="panel-heading">
                            <h4>
                              <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">
                              General Attendance Reports
                              </a>
                            </h4>
                          </div>
                          <div id="collapseTwo" class="panel-collapse collapse in">
                            <div class="panel-body">
                              Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
                            </div>
                          </div>
                        </div>
                        <div class="panel panel-default">
                          <div class="panel-heading">
                            <h4>
                              <a class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapseThree">
                              Plenary Attendance Reports
                              </a>
                            </h4>
                          </div>
                          <div id="collapseThree" class="panel-collapse collapse">
                            <div class="panel-body">
                              Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
    </div>
  </div>
</div>
<script src="{{asset('assets/plugins/typed/typed.js')}}"></script>
@endsection