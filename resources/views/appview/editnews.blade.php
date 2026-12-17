@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
    <h2><strong>Post News</strong></h2>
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
                        <input type="number" hidden style="display:none" value="{{$news[0]->id}}" name="id" class="form-control form-white" required />
                        <div class="row">
                            <div class="col-sm-12">
                                <label for="website" class="h6">Title *</label>
                                <input type="text" value="{{$news[0]->title}}" name="title" class="form-control form-white" required />
                            </div>
                            <div class="col-sm-12">
                                <label for="message" class="h6">Description *</label>
                                <textarea name="description" row="6" class="form-control form-white" required >{{$news[0]->description}}</textarea>
                            </div>
                        </div>
                        
                        <button type="submit" name="add_news" class="btn btn-primary m-t-20">Update News</button>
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