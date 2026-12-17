    @extends('layouts.master')
@section('content')
<style>
    .little{
        font-size: 10px;
        font-weight: bold;
        text-transform: uppercase;
        text-align: center;
        margin-bottom: 2px;
    }
</style>
<div class="page-content open">
    <div class="row">
        <div class="col-md-4">
          <div class="row">
            <div class="col-xlg-6 col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <div class="panel" style="">
                  <div class="panel-header">
                  <h3><strong>VIP</strong></h3>
                </div>
                <div class="panel-footer p-t-0 p-b-0 bg-white" data-height="60px" style="height: 60px;">
                  <div class="row">
                    <div class="col-xs-6">
                      <div class="text-center" style="margin-top: -14px"><i class="little">REG</i></div>
                      <div class="text-center m-b-4">
                        <i class="f-24 icon-users"></i>
                      </div>
                      <div class="text-center f-16" id="vipLive">- - - -</div>
                    </div>
                    <div class="col-xs-6">
                      <div class="text-center" style="margin-top: -14px"><i class="little">ATT</i></div>
                      <div class="text-center m-b-4">
                        <i class="f-24 icon-check"></i>
                      </div>
                      <div class="text-center f-16" id="vipaLive">- - -</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-xlg-6 col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <div class="panel" style="">
                  <div class="panel-header">
                  <h3><strong>DELEGATES</strong></h3>
                </div>
                <div class="panel-footer p-t-0 p-b-0 bg-white" data-height="60px" style="height: 60px;">
                  <div class="row">
                    <div class="col-xs-6">
                      <div class="text-center" style="margin-top: -14px"><i class="little">REG</i></div>
                      <div class="text-center m-b-5">
                        <i class="f-24 icon-users"></i>
                      </div>
                      <div class="text-center f-16" id="delegateLive">- - - -</div>
                    </div>
                    <div class="col-xs-6">
                      <div class="text-center" style="margin-top: -14px"><i class="little">ATT</i></div>
                      <div class="text-center m-b-5">
                        <i class="f-24 icon-check"></i>
                      </div>
                      <div class="text-center f-16" id="delegateaLive">- - -</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <br>
          
          <div class="row">
            <div class="col-xlg-6 col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <div class="panel bd-white" style="">
                  <div class="panel-header">
                  <h3><strong>SPEAKERS</strong></h3>
                </div>
                <div class="panel-footer p-t-0 p-b-0 bg-white" data-height="60px" style="height: 60px;">
                  <div class="row">
                    <div class="col-xs-6">
                      <div class="text-center" style="margin-top: -14px"><i class="little">REG</i></div>
                      <div class="text-center m-b-5">
                        <i class="f-24 icon-users"></i>
                      </div>
                      <div class="text-center f-16" id="speakerLive">- - - -</div>
                    </div>
                    <div class="col-xs-6">
                      <div class="text-center" style="margin-top: -14px"><i class="little">ATT</i></div>
                      <div class="text-center m-b-5">
                        <i class="f-24 icon-check"></i>
                      </div>
                      <div class="text-center f-16" id="speakeraLive">- - -</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="col-xlg-6 col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <div class="panel" style="">
                  <div class="panel-header">
                  <h3><strong>EXHIBITORS</strong></h3>
                </div>
                <div class="panel-footer p-t-0 p-b-0 bg-white" data-height="60px" style="height: 60px;">
                  <div class="row">
                    <div class="col-xs-6">
                      <div class="text-center" style="margin-top: -14px"><i class="little">REG</i></div>
                      <div class="text-center m-b-5">
                        <i class="f-24 icon-users"></i>
                      </div>
                      <div class="text-center f-16" id="exhibitorLive">- - - -</div>
                    </div>
                    <div class="col-xs-6">
                      <div class="text-center" style="margin-top: -14px"><i class="little">ATT</i></div>
                      <div class="text-center m-b-5">
                        <i class="f-24 icon-check"></i>
                      </div>
                      <div class="text-center f-16" id="exhibitoraLive">- - -</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <br>
          
          
          <div class="row">
            <div class="col-xlg-6 col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <div class="panel" style="">
                  <div class="panel-header">
                  <h3><strong>VISITORS</strong></h3>
                </div>
                <div class="panel-footer p-t-0 p-b-0 bg-white" data-height="60px" style="height: 60px;">
                  <div class="row">
                    <div class="col-xs-6">
                      <div class="text-center" style="margin-top: -14px"><i class="little">REG</i></div>
                      <div class="text-center m-b-5">
                        <i class="f-24 icon-users"></i>
                      </div>
                      <div class="text-center f-16" id="visitorLive">- - - -</div>
                    </div>
                    <div class="col-xs-6">
                      <div class="text-center" style="margin-top: -14px"><i class="little">ATT</i></div>
                      <div class="text-center m-b-5">
                        <i class="f-24 icon-check"></i>
                      </div>
                      <div class="text-center f-16" id="visitoraLive">- - - -</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-xlg-6 col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <div class="panel" style="">
                  <div class="panel-header">
                  <h3><strong>MEDIA</strong></h3>
                </div>
                <div class="panel-footer p-t-0 p-b-0 bg-white" data-height="60px" style="height: 60px;">
                  <div class="row">
                    <div class="col-xs-6">
                      <div class="text-center" style="margin-top: -14px"><i class="little">REG</i></div>
                      <div class="text-center m-b-5">
                        <i class="f-24 icon-users"></i>
                      </div>
                      <div class="text-center f-16" id="mediaLive">- - - -</div>
                    </div>
                    <div class="col-xs-6">
                      <div class="text-center" style="margin-top: -14px"><i class="little">ATT</i></div>
                      <div class="text-center m-b-5">
                        <i class="f-24 icon-check"></i>
                      </div>
                      <div class="text-center f-16" id="mediaaLive">- - - -</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div><br>
          
          <div class="row">
            <div class="col-xlg-6 col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <div class="panel" style="">
                  <div class="panel-header">
                  <h3><strong>SUPPORT</strong></h3>
                </div>
                <div class="panel-footer p-t-0 p-b-0 bg-white" data-height="60px" style="height: 60px;">
                  <div class="row">
                    <div class="col-xs-6">
                      <div class="text-center" style="margin-top: -14px"><i class="little">REG</i></div>
                      <div class="text-center m-b-5">
                        <i class="f-24 icon-users"></i>
                      </div>
                      <div class="text-center f-16" id="supportLive">- - - -</div>
                    </div>
                    <div class="col-xs-6">
                      <div class="text-center" style="margin-top: -14px"><i class="little">ATT</i></div>
                      <div class="text-center m-b-5">
                        <i class="f-24 icon-check"></i>
                      </div>
                      <div class="text-center f-16" id="supportaLive">- - -</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="col-xlg-6 col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <div class="panel" style="">
                  <div class="panel-header">
                  <h3><strong>LOC</strong></h3>
                </div>
                <div class="panel-footer p-t-0 p-b-0 bg-white" data-height="60px" style="height: 60px;">
                  <div class="row">
                    <div class="col-xs-6">
                      <div class="text-center" style="margin-top: -14px"><i class="little">REG</i></div>
                      <div class="text-center m-b-5">
                        <i class="f-24 icon-users"></i>
                      </div>
                      <div class="text-center f-16" id="locLive">- - - -</div>
                    </div>
                    <div class="col-xs-6">
                      <div class="text-center" style="margin-top: -14px"><i class="little">ATT</i></div>
                      <div class="text-center m-b-5">
                        <i class="f-24 icon-check"></i>
                      </div>
                      <div class="text-center f-16" id="locaLive">- - -</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            
            <div class="col-xlg-6 col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <div class="panel" style="">
                  <div class="panel-header">
                  <h3><strong>GUEST</strong></h3>
                </div>
                <div class="panel-footer p-t-0 p-b-0 bg-white" data-height="60px" style="height: 60px;">
                  <div class="row">
                    <div class="col-xs-6">
                      <div class="text-center" style="margin-top: -14px"><i class="little">REG</i></div>
                      <div class="text-center m-b-5">
                        <i class="f-24 icon-users"></i>
                      </div>
                      <div class="text-center f-16" id="guestLive">- - - -</div>
                    </div>
                    <div class="col-xs-6">
                      <div class="text-center" style="margin-top: -14px"><i class="little">ATT</i></div>
                      <div class="text-center m-b-5">
                        <i class="f-24 icon-check"></i>
                      </div>
                      <div class="text-center f-16" id="guestaLive">- - -</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            
          </div>
          
          <br>
          
            
          <!--<div class="row">-->
          <!--  <div class="col-xlg-6 col-lg-6 col-md-6 col-sm-6 col-xs-12">-->
          <!--    <div class="panel" style="">-->
          <!--        <div class="panel-header">-->
          <!--        <h3><strong>STAFF</strong></h3>-->
          <!--      </div>-->
          <!--      <div class="panel-footer p-t-0 p-b-0 bg-white" data-height="60px" style="height: 60px;">-->
          <!--        <div class="row">-->
          <!--          <div class="col-xs-6">-->
          <!--            <div class="text-center m-b-5">-->
          <!--              <i class="f-24 icon-users"></i>-->
          <!--            </div>-->
          <!--            <div class="text-center f-16">-->
          <!--              {{$staff}}-->
          <!--            </div>-->
          <!--          </div>-->
          <!--          <div class="col-xs-6">-->
          <!--            <div class="text-center m-b-5">-->
          <!--              <i class="f-24 icon-check"></i>-->
          <!--            </div>-->
          <!--            <div class="text-center f-16">-->
          <!--              0-->
          <!--            </div>-->
          <!--          </div>-->
          <!--        </div>-->
          <!--      </div>-->
          <!--    </div>-->
          <!--  </div>-->
          <!--  <div class="col-xlg-6 col-lg-6 col-md-6 col-sm-6 col-xs-12">-->
          <!--    <div class="panel" style="">-->
          <!--        <div class="panel-header">-->
          <!--        <h3><strong>GUEST</strong></h3>-->
          <!--      </div>-->
          <!--      <div class="panel-footer p-t-0 p-b-0 bg-white" data-height="60px" style="height: 60px;">-->
          <!--        <div class="row">-->
          <!--          <div class="col-xs-6">-->
          <!--            <div class="text-center m-b-5">-->
          <!--              <i class="f-24 icon-users"></i>-->
          <!--            </div>-->
          <!--            <div class="text-center f-16">-->
          <!--              {{$guest}}-->
          <!--            </div>-->
          <!--          </div>-->
          <!--          <div class="col-xs-6">-->
          <!--            <div class="text-center m-b-5">-->
          <!--              <i class="f-24 icon-check"></i>-->
          <!--            </div>-->
          <!--            <div class="text-center f-16">-->
          <!--              0-->
          <!--            </div>-->
          <!--          </div>-->
          <!--        </div>-->
          <!--      </div>-->
          <!--    </div>-->
          <!--  </div>-->
          <!--</div><br>-->
        </div>
        <div class="col-xlg-8 col-lg-8 col-md-8 col-sm-8 col-xs-12">
          <div class="panel">
              <div class="panel-header">
                <h3><i class="icon-users"></i> Live Registration</h3>
              </div>
              <div class="panel-content widget-table" data-height="250px" style="height: 250px;">
                    <div class="withScroll" data-height="250">
                    <table class="table">
                        <tbody>
                            @foreach($attnds as $attendance)
                           <tr>
                            <td>{{$attendance->name.' '.strtolower($attendance->activity)}}</td>
                            <td>
                            <i>
                            {{ Carbon\Carbon::parse($attendance->created_at)->diffForHumans()}}
                            </i>
                            </td>
                           </tr>
                           @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
          </div>
          <div class="panel">
              <div class="panel-header">
                <h3><i class="icon-check"></i> Live Attendance</h3>
              </div>
              <div class="panel-content widget-table" data-height="250px" style="height: 250px;">
                    <div class="withScroll" data-height="250">
                    <table class="table">
                        <tbody>
                            @foreach($data as $dt)
                           <tr>
                            <td>{{$dt->title.' '.$dt->firstname.' '.$dt->lastname.' '.'clocked in'}}</td>
                            <td><i>
                            {{ Carbon\Carbon::parse($dt->created_at)->diffForHumans()}}
                            </i>
                            </td>
                           </tr>
                           @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
          </div>
          <div id="plantain"></div>
        </div>
    </div>
</div>
<script>
function runAjaxRefresh(divID,search) {
    const xhttp = new XMLHttpRequest();
        xhttp.onload = function() {
        if(this.responseText > 0){
          document.getElementById(divID).innerHTML = this.responseText;
        }else{
          document.getElementById(divID).innerHTML = '- -';
        }
    }
    xhttp.open("GET", "{{ route('viplive') }}?query=" + search, true);
    xhttp.send();
}
function rerunAjaxVip(){
    runAjaxRefresh("vipLive","VIP")
}
function rerunAjaxDel(){
    runAjaxRefresh("delegateLive","DELEGATE")
}
function rerunAjaxSpk(){
    runAjaxRefresh("speakerLive","SPEAKER")
}
function rerunAjaxExh(){
    runAjaxRefresh("exhibitorLive","EXHIBITOR")
}
function rerunAjaxVis(){
    runAjaxRefresh("visitorLive","VISITOR")
}
function rerunAjaxMed(){
    runAjaxRefresh("mediaLive","MEDIA")
}
function rerunAjaxSup(){
    runAjaxRefresh("supportLive","SUPPORT")
}
function rerunAjaxLoc(){
    runAjaxRefresh("locLive","LOC")
}
function rerunAjaxGuest(){
    runAjaxRefresh("guestLive","GUEST")
}
//runAjaxRefresh("vipLives","STAFF");
setInterval(rerunAjaxVip,2000);
setInterval(rerunAjaxDel,2000);
setInterval(rerunAjaxSpk,2000);
setInterval(rerunAjaxExh,2000);
setInterval(rerunAjaxVis,2000);
setInterval(rerunAjaxMed,2000);
setInterval(rerunAjaxSup,2000);
setInterval(rerunAjaxLoc,2000);
setInterval(rerunAjaxGuest,2000);


function runAjaxAttendanceRefresh(divID,search) {
    const xhttp = new XMLHttpRequest();
      xhttp.onload = function() {
      if(this.responseText > 0){
          document.getElementById(divID).innerHTML = this.responseText;
      }else{
          document.getElementById(divID).innerHTML = '- -';
      }
    }
    xhttp.open("GET", "{{ route('vipalive') }}?query=" + search, true);
    xhttp.send();
}

function rerunVip(){
    runAjaxAttendanceRefresh("vipaLive","VIP")
}
function rerunDel(){
    runAjaxAttendanceRefresh("delegateaLive","DELEGATE")
}
function rerunSpk(){
    runAjaxAttendanceRefresh("speakeraLive","SPEAKER")
}
function rerunExh(){
    runAjaxAttendanceRefresh("exhibitoraLive","EXHIBITOR")
}
function rerunExh(){
    runAjaxAttendanceRefresh("exhibitoraLive","EXHIBITOR")
}
function rerunVis(){
    runAjaxAttendanceRefresh("visitoraLive","VISITOR")
}
function rerunMedia(){
    runAjaxAttendanceRefresh("mediaaLive","MEDIA")
}

function rerunSupport(){
    runAjaxAttendanceRefresh("supportaLive","SUPPORT")
}
function rerunLoc(){
    runAjaxAttendanceRefresh("locaLive","LOC")
}
function rerunGuest(){
    runAjaxAttendanceRefresh("guestaLive","GUEST")
}

setInterval(rerunVip,2000);
setInterval(rerunDel,2000);
setInterval(rerunSpk,2000);
setInterval(rerunExh,2000);
setInterval(rerunVis,2000);
setInterval(rerunMedia,2000);
setInterval(rerunSupport,2000);
setInterval(rerunLoc,2000);
setInterval(rerunGuest,2000);

// refresh table
function runAjaxTableRefresh() {
    $.ajax({
        url: "{{ route('realtimetable') }}",
        type : 'GET',
        data : {query:"hello"},
        datatype: 'json',
        success : function(data){
            $('#plantain').html(data);
        }
    });
}

runAjaxTableRefresh();
</script>
@endsection