@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
    <h2><strong>Create Agenda Speakers</strong></h2>
</div>
<div class="panel">
    <div class="panel-content">
      <ul class="nav nav-tabs nav-primary">
        <li class="active"><a href="#tab2_1" data-toggle="tab" aria-expanded="true"><i class="icon-home"></i> Speakers</a></li>
        <li class=""><a href="#tab2_2" data-toggle="tab" aria-expanded="false"><i class="icon-user"></i> Create Speakers</a></li>
      </ul>
      <div class="tab-content">
          
        <div class="tab-pane fade active in" id="tab2_1">
            <table class="table table-striped p-t-0" style="border: 1px solid #ccc;">
                <thead>
                    <tr>
                        <th style="text-transform: capitalize;">Speaker</th>
                        <th style="text-transform: capitalize;">Job Title</th>
                        <th style="text-transform: capitalize;">Speaker Image</th>
                        <th style="text-transform: capitalize;">Action</th>
                    </tr>
                </thead>
                
                <tbody>
                    
                    @if($speakers->isEmpty())
                    <tr class="item-row">
                        <td valign="top" colspan="7" class="">
                            <div align="center"><center>No Speakers Added Yet ...</center><br> <br>
                                <center><img src="{{asset('addnewitem.svg')}}" width="150"></center><br><br>
                            <div>
                        </td>
                    </tr>
                    @else
                        @foreach($speakers as $ct)
                        <tr>
                            <td>{{$ct->speaker_name}}</td>
                            <td>{{$ct->speaker_company}}</td>
                            <td><img style="height: 30px" src="https://nigeriaenergysummit.com/king/appupload/{{$ct->speaker_img}}" /></td>
                            <td style="display: flex">
                                <a class="btn btn-success btn-sm ml-3" href="{{url('editspeaker',$ct->id)}}">Edit</a>
                                <a class="btn btn-danger btn-sm ml-3" href="{{url('deletespeaker',$ct->id)}}">Delete</a>
                            </td>
                        </tr>
                        @endforeach
                    @endif
                </tbody>
                
            </table>
        </div>
        
        <div class="tab-pane fade" id="tab2_2">
            <div class="row column-seperation">
                <div class="col-md-12 line-separator">
                    <form class="form-horizontal" enctype="multipart/form-data" role="form" action="{{route('appspeakercreate')}}" method="POST" >
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-sm-12">
                                <label for="website" class="h6">Name of speaker *</label>
                                <input type="text" name="name_speaker" class="form-control form-white" required />
                            </div>
                            <div class="col-sm-12">
                                <label for="message" class="h6">Job Title *</label>
                                <input name="company" class="form-control form-white" required />
                            </div>
                            
                            <div class="col-sm-12">
                                <label for="message" class="h6">Select Event for Speaker</label>
                                <select name="eventspeaker" class="form-control form-white" required value="">
                                    <option value="">Select Event</option>
                                    
                                    @foreach($events as $ct)
                                    <option value="{{$ct->id}}">{{$ct->title}}({{$ct->description}})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <label for="website" class="h6">Speaker Image *</label>
                                <input type="file" name="file_speaker" class="form-control form-white" required>
                            </div>
                        </div>
                        
                        <button type="submit" name="add_speaker" class="btn btn-primary m-t-20">Add Speaker</button>
                    </form>
                </div>
            </div>
        </div>
        
    </div>
    </div>
</div>
          
</div>
<script type="text/javascript">
    $(document).ready(function () {
       $('#category').change(function () {
         var id = $(this).val();

         $('#subCategory').find('option').not(':first').remove();

         $.ajax({
            url:'profiles/'+id,
            type:'get',
            dataType:'json',
            success:function (response) {
                var len = 0;
                if (response.data != null) {
                    len = response.data.length;
                }

                if (len>0) {
                    for (var i = 0; i<len; i++) {
                         var id = response.data[i].id;
                         var name = response.data[i].firstname;

                         var option = "<option value='"+id+"'>"+firstname+"</option>"; 

                         $("#subCategory").append(option);
                    }
                }
            }
         })
       });
    });
</script>
@endsection