@extends('layouts.master')
@section('project')
{{$proj->eventcode}}
@endsection

@section('content')
<div class="page-content">
    <div class="header">
        <h2><strong>Project - create</strong></h2>
            
    </div>
    <div class="row">
        <div class="col-sm-12">
            {{-- <div class="panel"> --}}
                {{-- <div class="panel-content p-50"> --}}
                        <div class="row">
                        <form class="form-horizontal" role="form" action="{{route('project.store')}}" method="POST" >
                            {{ csrf_field() }}
                            <div class="row">
                                <div class="col-sm-6">
                                    <label for="firstname" class="h6">Name</label>
                                    <input type="text" name="pname" class="form-control form-white">
                                </div>
                                <div class="col-sm-6">
                                    <label for="lastname" class="h6">Short Name</label>
                                    <input type="text" name="sname" class="form-control form-white">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label for="email" class="h6">Event Start Date</label>
                                    <input type="date" name="event_start" class="form-control form-white">
                                </div>
                                <div class="col-sm-6">
                                    <label for="website" class="h6">Event End Date</label>
                                    <input type="date" name="event_end" class="form-control form-white">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label for="email" class="h6">venue</label>
                                    <input type="text" name="venue" class="form-control form-white">
                                </div>
                                <div class="col-sm-6">
                                    <label for="website" class="h6">Location</label>
                                    <input type="text" name="location" class="form-control form-white">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label for="email" class="h6">Upload file</label>
                                    <input type="file" name="passport" class="form-control form-white">
                                </div>
                                <div class="col-sm-6">
                                    <label for="website" class="h6">Event Code</label>
                                    <input type="text" name="event_code" class="form-control form-white">
                                </div>
                            </div>
                                <label for="message" class="h6">Description</label>
                                <textarea rows="7" name="description" class="form-control form-white"></textarea>

                                <center><button type="submit" class="btn btn-primary btn-square btn-embossed m-t-20">Save</button></center>
                        </form>
                        </div>
                {{-- </div>
            </div>     --}}
        </div>
    </div>
            <!-- </div>
          </div> -->
</div>
 @endsection