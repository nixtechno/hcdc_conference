@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
    <h2><strong>Create Push Notifications</strong></h2>
</div>
<div class="panel">
    <div class="panel-content">
      <ul class="nav nav-tabs nav-primary">
        <li class="active"><a href="#tab2_1" data-toggle="tab" aria-expanded="true"><i class="icon-home"></i> Sent Notifications</a></li>
        <li class=""><a href="#tab2_2" data-toggle="tab" aria-expanded="false"><i class="icon-user"></i> Send Push Notifications</a></li>
      </ul>
      <div class="tab-content">
          
        <div class="tab-pane fade active in" id="tab2_1">
            <table class="table table-striped p-t-0" style="border: 1px solid #ccc;">
                <thead>
                    <tr>
                        <th style="text-transform: capitalize;">Title</th>
                        <th style="text-transform: capitalize;">Description</th>
                        <th style="text-transform: capitalize;">Sent Date</th>
                    </tr>
                </thead>
                
                <tbody>
                    
                    @if($notes->isEmpty())
                    <tr class="item-row">
                        <td valign="top" colspan="7" class="">
                            <div align="center"><center>No Push Notifications Sent ...</center><br> <br>
                                <center><img src="{{asset('addnewitem.svg')}}" width="150"></center><br><br>
                            <div>
                        </td>
                    </tr>
                    @else
                        @foreach($notes as $ct)
                        <tr>
                            <td>{{$ct->title}}</td>
                            <td>{{$ct->description}}</td>
                            <td>{{$ct->created_at}}</td>
                        </tr>
                        @endforeach
                    @endif
                </tbody>
                
            </table>
        </div>
        
        <div class="tab-pane fade" id="tab2_2">
            <div class="row column-seperation">
                <div class="col-md-12 line-separator">
                    <form class="form-horizontal" role="form" action="{{route('sendnotifyapp')}}" method="POST" >
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-sm-12">
                                <label for="website" class="h6">Title</label>
                                <input type="text" name="app_title" class="form-control form-white" required />
                            </div>
                            <div class="col-sm-12">
                                <label for="website" class="h6">Description</label>
                                <textarea name="app_desc" rows="8" class="form-control form-white" required></textarea>
                            </div>
                        </div>
                        
                        <button type="submit" name="add_speaker" class="btn btn-primary m-t-20">Send Notification</button>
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