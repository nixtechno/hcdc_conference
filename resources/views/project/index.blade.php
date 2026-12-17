@extends('layouts.master')
@section('project')
{{$proj->eventcode}}
@endsection
@section('content')
<div class="page-content">
    <div class="header">
        <h2><strong>Project Information </strong></h2>
        <div class="breadcrumb-wrapper">
            <ol class="breadcrumb">
                <li><a href="{{url('project/create')}}" class="btn btn-dark">New Project</a></li>
            </ol>
        </div>
    </div>
  <div class="row">
    <div>
      
    </div>
  </div>
    <div class="row"><br>
            <div class="col-md-1"></div>
            <div class="col-md-10 portlets ui-sortable">
              <div class="panel">
                <div class="panel-content withScroll mCustomScrollbar _mCS_17" data-height="450" style="height: 500px;"><div class="mCustomScrollBox mCS-light" id="mCSB_17" style="position:relative; height:100%; overflow:hidden; max-width:100%;"><div class="mCSB_container" style="position:relative; top:0;">
                  <table class="table table-striped">
                    @foreach ($projects as $item)
                      <tbody>
                        <tr>
                          <td>Project Name</td>
                          <td> <span class="p-l-10 c-green">{{$item->name}}</span></td>
                        </tr>
                        <tr>
                          <td></td>
                          <td></td>
                        </tr>
                        <tr>
                          <td>Short Name</td>
                          <td> <span class="p-l-10 c-green">{{$item->short_name}}</span></td>
                        </tr>
                        <tr>
                          <td></td>
                          <td></td>
                        </tr>
                        <tr>
                          <td>Event Start</td>
                          <td> <span class="p-l-10 c-green">{{$item->event_start}}</span></td>
                        </tr>
                        <tr>
                          <td></td>
                          <td></td>
                        </tr>
                        <tr>
                          <td>Event End</td>
                          <td> <span class="p-l-10 c-green">{{$item->event_end}}</span></td>
                        </tr>
                        <tr>
                          <td></td>
                          <td></td>
                        </tr>
                        <tr>
                          <td>Venue</td>
                          <td> <span class="p-l-10 c-green">{{$item->venue}}</span></td>
                        </tr>
                        <tr>
                          <td></td>
                          <td></td>
                        </tr>
                        <tr>
                          <td>Location</td>
                          <td> <span class="p-l-10 c-green">{{$item->location}}</span></td>
                        </tr>
                        <tr>
                          <td></td>
                          <td></td>
                        </tr>
                        <tr>
                          <td>Description</td>
                          <td> <span class="p-l-10 c-green">{{$item->description}}</span></td>
                        </tr>
                        <tr>
                          <td></td>
                          <td></td>
                        </tr>
                        <tr>
                          <td>Event Code</td>
                          <td> <span class="p-l-10 c-green">{{$item->eventcode}}</span></td>
                        </tr>
                        <tr>
                          <td></td>
                          <td></td>
                        </tr>
                        
                      </tbody>
                      
                        
                    @endforeach
                    </table>
                </div>
                <div class="mCSB_scrollTools" style="position: absolute; display: block; opacity: 0;">
                  <div class="mCSB_draggerContainer">
                    <div class="mCSB_dragger" style="position: absolute; height: 192px; top: 0px;" oncontextmenu="return false;">
                      <div class="mCSB_dragger_bar" style="position: relative; line-height: 192px;"></div>
                    </div>
                    <div class="mCSB_draggerRail"></div>
                  </div>
                </div>
              </div></div>
              </div>
            </div>
            <div class="col-md-1"></div>
            
          </div>          
</div>
@endsection