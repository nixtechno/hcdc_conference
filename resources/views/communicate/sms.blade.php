@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
    <h2><strong>SMS Module</strong></h2>
    <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIES2022</a></li>
                <li class="active">SMS</li>
              </ol>
            </div>
</div>
@if(session()->has('message'))
<div class="alert alert-{{session()->get('type')}} media fade in">
  <p><strong>{{session()->get('message')}}!</strong></p>
</div>
@endif
<div class="panel">
    <div class="panel-content">
      <ul class="nav nav-tabs nav-primary">
        <li class="active"><a href="#tab2_1" data-toggle="tab" aria-expanded="true"><i class="icon-home"></i> Group Message</a></li>
        <li class=""><a href="#tab2_2" data-toggle="tab" aria-expanded="false"><i class="icon-user"></i> individual</a></li>
        <li class=""><a href="#tab2_3" data-toggle="tab" aria-expanded="false"><i class="icon-cloud-download"></i> History</a></li>
        <li class=""><a href="#tab2_3" data-toggle="tab" aria-expanded="false"><i class="icon-diskette"></i> Saved Messages</a></li>
      </ul>
      <div class="tab-content">
        <div class="tab-pane fade active in" id="tab2_1">
          <div class="row column-seperation">
            <div class="col-md-8 line-separator">
              <form class="form-horizontal" role="form" action="{{route('sms.store')}}" method="POST" >
               {{ csrf_field() }}
                  <div class="row">
                    <div class="col-sm-12">
                        <label for="website" class="h6">Sender ID*</label>
                        <input type="text" name="sender" id="website" class="form-control form-white" value="NIES2022" readonly>
                    </div>
                  </div><br>
                  <label for="message" class="h6">Message*</label>
                  <!--<textarea rows="15" name="message" id="message" class="form-control form-white" required></textarea>-->
                <textarea rows="10" name="message" onkeypress="countPagesNCharacters();" onkeyup="countPagesNCharacters();" onblur="countPagesNCharacters();" class="form-control form-white" id="SentMessageMessage" required ></textarea>
            </div>
            <div class="col-md-4">
              <label>Message To:</label>
              <div class="form-group">
              <select multiple class="form-control form-white" name="group[]">
                <option>STAFF</option>
                <option>EXHIBITOR</option>
                <option>SPEAKER</option>
                <option>VIP</option>
                <option>DELEGATE</option>
                <option>MEDIA</option>
                <option>VISITOR</option>
                <option>VVIP</option>
              </select>
              </div>
              
              <br><br><br><br><br><br>
              <button type="submit" name="sms_group" class="btn btn-primary m-t-20">Send message</button>
               </form>
            </div>
          </div>
        </div>
        <div class="tab-pane fade" id="tab2_2">
          <div class="row column-seperation">
            <div class="col-md-8 line-separator">
              <form class="form-horizontal" role="form" action="{{route('sms.store')}}" method="POST" >
               {{ csrf_field() }}
                  <div class="row">
                    <div class="col-sm-12">
                        <label for="website" class="h6">Sender ID*</label>
                        <input type="text" name="sender" id="website" class="form-control form-white" value="NIES2022" readonly>
                    </div>
                  </div><br>
                  <label for="message" class="h6">Message*</label>
                  <!--<textarea rows="15" name="message" id="message" class="form-control form-white" required></textarea>-->
                <textarea rows="10" name="message" onkeypress="countPagesNCharacters();" onkeyup="countPagesNCharacters();" onblur="countPagesNCharacters();" class="form-control form-white" id="SentMessageMessage" required ></textarea>
            </div>
            <div class="col-md-4">
              <label>Message To:</label>
              <div class="form-group">
                 <select class="form-control form-white input-md" data-search="true" id="finder" name="profile">
                <option value="0">-- Select Profile --</option>
                 @foreach($categories as $category)
                    <option value="{{ $category->contactnumber }}">{{ $category->firstname.' '.$category->middlename.' '.$category->lastname }}</option>
                 @endforeach
              </select><br><br><br>
              </div>
              
              <br><br><br><br><br><br>
              <button type="submit" name="sms_single" class="btn btn-primary m-t-20">Send message</button>
               </form>
            </div>
          </div>
        </div>
        <div class="tab-pane fade" id="tab2_3">
          <table class="table table-striped p-t-0" style="border: 1px solid #ccc;">
            <thead>
              <tr>
                <th style="width:" class="unseen text-center"><input type="checkbox"></th>
                <th  style="text-transform: capitalize;">Title</th>
                <th  style="text-transform: capitalize;">Author</th>
                <th  style="text-transform: capitalize;">Categories</th>
                <th  style="text-transform: capitalize;">Tags</th>
                <th><i class="glyphicon glyphicon-comment"></i></th>
                <th  style="text-transform: capitalize;">Date</th>
              </tr>
            </thead>
            <tbody>
              <tr class="item-row">
                <td valign="top" colspan="7" class="">
                    <div align="center"><center>No data available in table</center><br> <br>
                        <center><img src="{{asset('addnewitem.svg')}}" width="150"></center><br><br>
                    <div>
                </td>
              </tr>                      
            </tbody>
            <tfoot>
             <tr>
                <th style="width:" class="unseen text-center"><input type="checkbox"></th>
                <th  style="text-transform: capitalize;">Title</th>
                <th  style="text-transform: capitalize;">Author</th>
                <th  style="text-transform: capitalize;">Categories</th>
                <th  style="text-transform: capitalize;">Tags</th>
                <th><i class="glyphicon glyphicon-comment"></i></th>
                <th  style="text-transform: capitalize;">Date</th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>
</div>
          
</div>
<script src="{{ asset('assets/plugins/jquery/jquery-1.11.1.min.js') }}"></script>
<script src="{{ asset('assets2/js/function.js') }}"></script>
<script language="javascript" type="text/javascript">
    loadVars();
    //countCharacters();
    getContacts();
    countRecipients();
    countPagesNCharacters();
    toggleSchedule(document.getElementById('enable_schedule'));

  function counta(val){

    val = val.split("\n").join('??').split('{').join('??').split('}').join('??');

    val = val.split('\\').join('??').split('[').join('??').split(']').join('??');

    val = val.split('~').join('??').split('|').join('??').split('^').join('??');

    val = val.split('€').join('??').split('"').join('??').split("'").join('??');

    len = val.length;

    if(len<=160){

      jQuery('#count').html('Page: '+Math.ceil(len/160)+ ', Characters left: ' + (1+((160 - 1) * Math.ceil(len/160))-len) + ', Total Typed Characters: '+len);

      jQuery('#hiddenCount').html(Math.ceil(len/160)+' page');

    } else {

      jQuery('#count').html('Page: '+Math.ceil(len/151)+ ', Characters left: ' + (1+((151 - 1) * Math.ceil(len/151))-len) + ', Total Typed Characters: '+len);  

      jQuery('#hiddenCount').html(Math.ceil(len/151)+' pages');

    }

    countDest();

  }
 
</script>
@endsection