@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
    <h2><strong>Edit Stream</strong></h2>
</div>
<div class="panel">
    <div class="panel-content">
      <ul class="nav nav-tabs nav-primary">
        <li class="active"><a href="#tab2_1" data-toggle="tab" aria-expanded="true"><i class="icon-home"></i> Edit News</a></li>
      </ul>
      <div class="tab-content">
        <div class="tab-pane fade active in" id="tab2_1">
            <div class="row column-seperation">
                <div class="col-md-12 line-separator">
                    <form class="form-horizontal" enctype="multipart/form-data" role="form" action="{{route('updatenews')}}" method="POST" >
                        {{ csrf_field() }}
                        <input type="number" hidden style="display:none" value="{{$streams[0]->id}}" name="id" class="form-control form-white" required />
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
                                <input type="text" name="stream_link" value="" class="form-control form-white" placeholder="paste only the youtube video ID e.g QEHm3B5FXZc" required>
                            </div>
                        </div>
                        <button type="submit" name="add_news" class="btn btn-primary m-t-20">Update Stream</button>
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