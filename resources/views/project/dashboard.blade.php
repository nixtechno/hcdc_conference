@extends('layouts.master')

@section('content')
         <div class="page-content">
          
            @foreach ($projects as $item)
            <div class="col-md-4 m-b-30">
            <form id="prj" action="get.php" method=""><input type="hidden" name="" value="{{$item->id}}">
              <a href=""><div class="panel panel-default">
                <div class="panel-body p-10">
                  <div class="text-center col-xs-4">
                    <img src="{{asset('uploads/'.$item->passport)}}" class="img-responsive" alt="avatar 4">
                  </div>
                  <div class="clearfix col-xs-8">
                    <h3 class="c-dark w-600">{{$item->name}}</h3>
                    <p class="c-gray"><i class="fa fa-map-marker p-r-10"></i>{{$item->venue}}, {{$item->location}}</p>
                  </div>
                </div>
                {{-- <div class="panel-footer p-t-0 p-b-0">
                  <div class="row">
                    <div class="col-xs-4 bg-blue p-20">
                      <div class="text-center m-b-10">
                        <i class="f-24 icon-speech"></i>
                      </div>
                      <div class="text-center f-16">
                        &nbsp;
                      </div>
                    </div>
                    <div class="col-xs-4 bg-purple p-20">
                      <div class="text-center m-b-10">
                        <i class="f-24 icon-users"></i>
                      </div>
                      <div class="text-center f-16">
                        &nbsp;
                      </div>
                    </div>
                    @if ($item->status == 0)
                    <div class="col-xs-4 bg-primary p-20">
                      <div class="text-center m-b-10">
                        <i class="f-24 fa icon-refresh"></i>
                      </div>
                      <div class="text-center f-16">
                        Started
                      </div>
                    </div>
                    @else
                    <div class="col-xs-4 bg-red p-20">
                      <div class="text-center m-b-10">
                        <i class="f-24 fa icon-clock"></i>
                      </div>
                      <div class="text-center f-16">
                        Ended
                      </div>
                    </div>    
                    @endif
                  </div>
                </div> --}}
              </div></a>
            </form>
            <script>
            function myFunction() {
                document.getElementById("prj").submit();
            }
        </script>
            </div>
            @endforeach
          <br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
          <br><br><br><br><br><br><br><br><br><br><br><br>
          <div class="footer">
            <div class="copyright">
              <p class="pull-left sm-pull-reset">
                <span>Copyright <span class="copyright">©</span> 2021 </span>
                <span>oraCode</span>.
                <span>All rights reserved. </span>
              </p>
              <p class="pull-right sm-pull-reset">
                <span><a href="#" class="m-r-10">Support</a> | <a href="#" class="m-l-10 m-r-10">Terms of use</a> | <a href="#" class="m-l-10">Privacy Policy</a></span>
              </p>
            </div>
          </div>
        </div>

        @endsection