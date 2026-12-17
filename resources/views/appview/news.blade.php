@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
    <h2><strong>Post News</strong></h2>
</div>
<div class="panel">
    <div class="panel-content">
      <ul class="nav nav-tabs nav-primary">
        <li class="active"><a href="#tab2_1" data-toggle="tab" aria-expanded="true"><i class="icon-home"></i> All News</a></li>
        <li class=""><a href="#tab2_2" data-toggle="tab" aria-expanded="false"><i class="icon-user"></i> Create News</a></li>
      </ul>
      <div class="tab-content">
          
        <div class="tab-pane fade active in" id="tab2_1">
            <table class="table table-striped p-t-0" style="border: 1px solid #ccc;">
                <thead>
                    <tr>
                        <th style="text-transform: capitalize;">Title</th>
                        <th style="text-transform: capitalize;">Description</th>
                        <th style="text-transform: capitalize;">News Image</th>
                        <th style="text-transform: capitalize;">Action</th>
                    </tr>
                </thead>
                
                <tbody>
                    
                    @if($news->isEmpty())
                    <tr class="item-row">
                        <td valign="top" colspan="7" class="">
                            <div align="center"><center>No News Has Been Added Yet ...</center><br> <br>
                                <center><img src="{{asset('addnewitem.svg')}}" width="150"></center><br><br>
                            <div>
                        </td>
                    </tr>
                    @else
                        @foreach($news as $ct)
                        <tr>
                            <form>
                                <td>{{$ct->title}}</td>
                                <td>{{$ct->description}}</td>
                                <td><img style="height: 30px" src="https://nigeriaenergysummit.com/king/appupload/{{$ct->image}}" /></td>
                                <td style="display: flex">
                                    <a class="btn btn-success btn-sm ml-3" href="{{url('newsedit',$ct->id)}}">Edit</a>
                                    <a class="btn btn-danger btn-sm ml-3" href="{{url('deletenews',$ct->id)}}">Delete</a>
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
                    <form class="form-horizontal" enctype="multipart/form-data" role="form" action="{{route('appnewscreate')}}" method="POST" >
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-sm-12">
                                <label for="website" class="h6">Title *</label>
                                <input type="text" name="title" class="form-control form-white" required />
                            </div>
                            <div class="col-sm-12">
                                <label for="message" class="h6">Description *</label>
                                <textarea name="description" row="6" class="form-control form-white" required ></textarea>
                            </div>
                            <div class="col-sm-6">
                                <label for="website" class="h6">News Image * (max 300kb)</label>
                                <input type="file" name="file_news" class="form-control form-white" required>
                            </div>
                        </div>
                        
                        <button type="submit" name="add_news" class="btn btn-primary m-t-20">Create News</button>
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