@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
    <h2><strong>Edit Speaker</strong></h2>
</div>
<div class="panel">
    <div class="panel-content">
      <ul class="nav nav-tabs nav-primary">
        <li class="active"><a href="#tab2_1" data-toggle="tab" aria-expanded="true"><i class="icon-home"></i> Edit Speaker</a></li>
      </ul>
      <div class="tab-content">
        <div class="tab-pane fade active in" id="tab2_1">
            <div class="row column-seperation">
                <div class="col-md-12 line-separator">
                    <form class="form-horizontal" role="form" action="{{route('updatespeakers')}}" method="POST" >
                        {{ csrf_field() }}
                        <input type="number" hidden style="display:none" value="{{$speaker[0]->id}}" name="speaker_id" class="form-control form-white" required />
                        <div class="row">
                            <div class="col-sm-12">
                                <label for="website" class="h6">Speaker Name *</label>
                                <input type="text" value="{{$speaker[0]->speaker_name}}" name="speaker_name" class="form-control form-white" required />
                            </div>
                            <div class="col-sm-12">
                                <label for="website" class="h6">Job Title *</label>
                                <input type="text" value="{{$speaker[0]->speaker_company}}" name="speaker_title" class="form-control form-white" required />
                            </div>
                            
                            <div class="col-sm-12">
                                <label for="message" class="h6">Select Event for Speaker</label>
                                <select name="eventspeaker" class="form-control form-white">
                                    <option value="{{$speaker[0]->speaker_event}}">Select Event to change</option>
                                    @foreach($events as $ct)
                                    <option value="{{$ct->id}}">{{$ct->title}}({{$ct->description}})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-12">
                                <label for="message" class="h6">Speaker Image *</label>
                                <img src="https://nigeriaenergysummit.com/king/appupload/{{$speaker[0]->speaker_img}}" height="50" style="margin-top: 10px;margin-bottom: 20px" />
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary m-t-20" name="updatespeakers">Update Speaker</button>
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