@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
            <h2><a href="{{url('/sponsors')}}" class="btn btn-primary btn-square m-b-0"><i class="icon-arrow-left"></i></a><strong class="m-10">Sponsors Recycle Bin</strong></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIPS SUMMIT CONFERENCE</a></li>
                <li>Sponsors</li>
                <li class="active">Recycle Bin</li>
              </ol>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12">
                  <p>
                    <a href="#">All({{$tcount}})</a>
                    </p>
                    <button style="margin-bottom: 10px" class="btn btn-primary delete_all" data-url="{{ url('myproductsDeleteAll') }}">Delete All Selected</button>
                  <table class="table table-striped p-t-0" style="border: 1px solid #ccc;">
                    <thead>
                      <tr>
                        <th style="width:" class="unseen text-center"><input type="checkbox" id="master"></th>
                        <th  style="text-transform: capitalize;">Title</th>
                        <th  style="text-transform: capitalize;">Company's Rep</th>
                        <th  style="text-transform: capitalize;">Sales Rep</th>
                        <th  style="text-transform: capitalize;">Categories</th>
                        <th  style="text-transform: capitalize;">Date</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($spons as $item)
                      <tr class="item-row" id="tr_{{$item->id}}">
                        <td class="delete-wprs">
                          <p class="qty text-center"><input type="checkbox" class="sub_chk" data-id="{{$item->id}}"></p>
                        </td>
                        <td class="effect-layla">
                          <div>
                            <p><strong>{{$item->company_name}}</strong></p>
                          </div><form action="{{ route('sponsors.update',$item->id) }}" method="POST">@csrf
                          @method('PUT')<input type="hidden" name="trash" value="1"/>
                          <p class="width-100p"><small><button type="submit" class="btn btn-sm btn-link">Restore</button></form> | <a 
                           href="{{url('sponsors',$item->id)}}"
                           style="color: red"
                           data-tr="tr_{{$item->id}}"
                           data-toggle="confirmation"
                           data-btn-ok-label="Delete" data-btn-ok-icon="fa fa-remove"
                           data-btn-ok-class="btn btn-sm btn-danger"
                           data-btn-cancel-label="Cancel"
                           data-btn-cancel-icon="fa fa-chevron-circle-left"
                           data-btn-cancel-class="btn btn-sm btn-default"
                           data-title="Are you sure you want to delete ?"
                           data-placement="left" data-singleton="true"
                            ><i>Delete Permanently</i></a></small></p>
                        </td>
                        <td>{{$item->cperson}}</td>
                        <td>{{$item->sperson}}</td>
                        <td>{{$item->category}}</td>
                        <td><p> Published <br>{{$item->created_at}}</p></td>
                      </tr>
                      @endforeach
                    </tbody>
                    <tfoot>
                     <tr>
                        <th style="width:" class="unseen text-center"><input type="checkbox" class="sub_chk"></th>
                        <th  style="text-transform: capitalize;">Title</th>
                        <th  style="text-transform: capitalize;">Company's Rep</th>
                        <th  style="text-transform: capitalize;">Sales Rep</th>
                        <th  style="text-transform: capitalize;">Categories</th>
                        <th  style="text-transform: capitalize;">Date</th>
                      </tr>
                    </tfoot>
                  </table>
                  <script type="text/javascript">
    $(document).ready(function () {


        $('#master').on('click', function(e) {
         if($(this).is(':checked',true))  
         {
            $(".sub_chk").prop('checked', true);  
         } else {  
            $(".sub_chk").prop('checked',false);  
         }  
        });


        $('.delete_all').on('click', function(e) {


            var allVals = [];  
            $(".sub_chk:checked").each(function() {  
                allVals.push($(this).attr('data-id'));
            });  


            if(allVals.length <=0)  
            {  
                alert("Please select row.");  
            }  else {  


                var check = confirm("Are you sure you want to delete this row?");  
                if(check == true){  


                    var join_selected_values = allVals.join(","); 


                    $.ajax({
                        url: $(this).data('url'),
                        type: 'DELETE',
                        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                        data: 'ids='+join_selected_values,
                        success: function (data) {
                            if (data['success']) {
                                $(".sub_chk:checked").each(function() {  
                                    $(this).parents("tr").remove();
                                });
                                alert(data['success']);
                            } else if (data['error']) {
                                alert(data['error']);
                            } else {
                                alert('Whoops Something went wrong!!');
                            }
                        },
                        error: function (data) {
                            alert(data.responseText);
                        }
                    });


                  $.each(allVals, function( index, value ) {
                      $('table tr').filter("[data-row-id='" + value + "']").remove();
                  });
                }  
            }  
        });


        $('[data-toggle=confirmation]').confirmation({
            rootSelector: '[data-toggle=confirmation]',
            onConfirm: function (event, element) {
                element.trigger('confirm');
            }
        });


        $(document).on('confirm', function (e) {
            var ele = e.target;
            e.preventDefault();


            $.ajax({
                url: ele.href,
                type: 'DELETE',
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                success: function (data) {
                    if (data['success']) {
                        $("#" + data['tr']).slideUp("slow");
                        alert(data['success']);
                    } else if (data['error']) {
                        alert(data['error']);
                    } else {
                        alert('Whoops Something went wrong!!');
                    }
                },
                error: function (data) {
                    alert(data.responseText);
                }
            });


            return false;
        });
    });
</script>

                <!-- </div> -->
              <!-- </div> -->
            </div>
          </div>
        </div>
           @endsection