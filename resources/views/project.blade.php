@extends('layouts.onsite')

@section('content')
<div class="page-content">
    <div class="header">
      <h2><strong class="m-10">Select Project</strong></h2>
    </div>
    @foreach ($projects as $item)
            <div class="col-md-4 m-b-30">
            <form id="prj" action="{{route('dashboard.store')}}" method="POST">{{ csrf_field() }}<input type="hidden" name="project_id" value="{{$item->id}}">
              <button class="panel panel-default">
                <div class="panel-body p-10">
                  <div class="text-center col-xs-4">
                    <img src="{{asset('uploads/'.$item->passport)}}" class="img-responsive" alt="avatar 4">
                  </div>
                  <div class="clearfix col-xs-8">
                    <h3 class="c-dark w-600">{{$item->name}}</h3>
                    <p class="c-gray"><i class="fa fa-map-marker p-r-10"></i>{{$item->venue}}, {{$item->location}}</p>
                  </div>
                </div>
                
              </button>
            </form>
            </div>
            @endforeach
</div>
@endsection
