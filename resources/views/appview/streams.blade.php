@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
    <h2><strong>Create Live Streams</strong></h2>
</div>
<div class="panel">
    <div class="panel-content">
      <ul class="nav nav-tabs nav-primary">
        <li class="active"><a href="#tab2_1" data-toggle="tab" aria-expanded="true"><i class="icon-home"></i> Streams</a></li>
        <li class=""><a href="#tab2_2" data-toggle="tab" aria-expanded="false"><i class="icon-user"></i> Add Live Stream</a></li>
      </ul>
      <div class="tab-content">
          
        <div class="tab-pane fade active in" id="tab2_1">
            <table class="table table-striped p-t-0" style="border: 1px solid #ccc;">
                <thead>
                    <tr>
                        <th style="text-transform: capitalize;">Video Link</th>
                        <th style="text-transform: capitalize;">Title</th>
                        <th style="text-transform: capitalize;">Status</th>
                        <th style="text-transform: capitalize;">Action</th>
                    </tr>
                </thead>
                
                <tbody>
                    
                    @if($allstreams->isEmpty())
                    <tr class="item-row">
                        <td valign="top" colspan="7" class="">
                            <div align="center"><center>No Speakers Added Yet ...</center><br> <br>
                                <center><img src="{{asset('addnewitem.svg')}}" width="150"></center><br><br>
                            <div>
                        </td>
                    </tr>
                    @else
                        @foreach($allstreams as $ct)
                        <tr>
                            <form action="{{route('updatestream')}}" method="POST">
                                {{ csrf_field() }}
                                <input value="{{$ct->id}}" hidden name="stream_id" />
                                <td><a href="https://www.youtube.com/watch?v={{$ct->video_id}}" target="_blank">{{$ct->video_id}}</a></td>
                                <td><input value="{{$ct->title}}" class="form-control" name="video_title" /></td>
                                <td>
                                    <select name="stream_status">
                                        @if($ct->status == 1)
                                        <option value="1">Live</option>
                                        <option value="0">Watched</option>
                                        @else
                                            <option value="0">Watched</option>
                                            <option value="1">Live</option>
                                        @endif
                                    </select>
                                </td>
                                <td style="display: flex">
                                    <button class="btn btn-success btn-sm mr-3" >Update</button>
                                    <a href="{{url('deletestream',$ct->id)}}" class="btn btn-danger btn-sm">Delete</a>
                                </td>
                            </form>
                        </tr>
                        @endforeach
                    @endif
                </tbody>
                
            </table>
        </div>
        
        <div class="tab-pane fade" id="tab2_2">
            <div class="row column-seperation">
                <div class="col-md-12 line-separator">
                    <form class="form-horizontal" role="form" action="{{route('appstreamcreate')}}" method="POST" >
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-sm-12">
                                <label for="website" class="h6">Stream Title *</label>
                                <input type="text" name="stream_title" class="form-control form-white" required />
                            </div>
                            
                            <div class="col-sm-6">
                                <label for="message" class="h6">Select Stream Status</label>
                                <select name="stream_status" class="form-control form-white" required >
                                    <option value="">Select Status</option>
                                    <option value="1">Live</option>
                                    <option value="0">Watched</option>
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <label for="website" class="h6" style="color: red">Stream Link (Read the placeholder)</label>
                                <input type="text" name="stream_link" class="form-control form-white" placeholder="paste only the youtube video ID e.g QEHm3B5FXZc" required>
                            </div>
                        </div>
                        
                        <button type="submit" name="add_speaker" class="btn btn-primary m-t-20">Add Stream</button>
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