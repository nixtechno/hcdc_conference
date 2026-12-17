@extends('layouts.master')
@section('content')
  <div class="page-content">
          <div class="header">
            <h2><strong>Event Prices</strong></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIES</a></li>
                <li class="active">Event Prices</li>
              </ol>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12">
                
              <table class="table table-striped p-t-0 data-table" style="border: 1px solid #ccc;">
                <thead>
                  <tr>
                    <th width="3%">#</th>
                    <th width="35%" style="text-transform: capitalize;">Item</th>
                    <th width="10%" style="text-transform: capitalize;">Price</th>
                    <th width="10%" style="text-transform: capitalize;">Actioned By</th>
                  </tr>
                </thead>
                <?php $i = 1; ?>
                <tbody>
                
                    @if($vip != 1)
                    <tr>
                    <form class="form-horizontal" role="form" action="{{route('pricing')}}" method="POST" >
                   {{ csrf_field() }}
                    <td></td>
                    <td>VIP</td>
                    <td><input type="hidden" value="VIP" name="event_name"><input type="number" class="form-control" name="amount" /></td>
                    <td><button>Submit</button></td>
                    <td></td>
                    </form>
                    </tr>
                    @endif
                    @if($delegate != 1)
                    <tr>
                    <form class="form-horizontal" role="form" action="{{route('pricing')}}" method="POST" >
                   {{ csrf_field() }}
                    <td></td>
                    <td>DELEGATE</td>
                    <td><input type="hidden" value="DELEGATE" name="event_name"><input type="number" class="form-control" name="amount" /></td>
                    <td><button>Submit</button></td>
                    <td></td>
                    </form
                    </tr>
                    @endif
                    @if($visitor != 1)
                    <tr>
                    <form class="form-horizontal" role="form" action="{{route('pricing')}}" method="POST" >
                   {{ csrf_field() }}
                    <td></td>
                    <td>VISITOR</td>
                    <td><input type="hidden" value="VISITOR" name="event_name"><input type="number" class="form-control" name="amount" /></td>
                    <td><button>Submit</button></td>
                    <td></td>
                    </form>
                    </tr>
                    @endif
                    
                    @foreach($coups as $datt)
                    <tr>
                        <td class="center">
    						<div class="action-buttons">
    							<a href="#" class="green bigger-140 show-details-btn" title="Show Details">
    								<i class="ace-icon fa fa-angle-double-down"></i>
    								<span class="sr-only">Details</span>
    							</a>
    						</div>
    					</td>
                        <td>{{ $datt->item }}</td>
                        <td>
                            @if($datt->item == 'VISITOR')
                            &#8358;{{ $datt->amount }}
                            @else
                            {{'$'.$datt->amount }}
                            @endif
                        </td>
                        <td>{{ $datt->create_staff_id}}</td>
                    </tr>
                    <tr class="detail-row">
    					<td colspan="4" class="bg-default">
    					    <form class="form-horizontal" role="form" action="/finance_prices_update/{{$datt->id}}" method="POST" >
                             {{ csrf_field() }}
                             <div class="col-sm-6">
                                <label for="title" class="h6">Item Name</label>
        					    <input type="text" placeholder="Item name" value="{{ $datt->item }}" class="form-control form-white" name="event_name" />
        					 </div>
        					 <div class="col-sm-6">
                                <label for="title" class="h6">Amount</label>
        					    <input type="number" name="amount" class="form-control form-white" placeholder="Amount" value="{{ $datt->amount }}"/>
        					 </div>
        					 <center><button type="submit" class="btn btn-success m-t-20">Update</button><a href="finance_prices_delete/{{ $datt->id }}" class="btn btn-danger m-t-20">Delete</a></center>
        					</form>
    					</td>
    				</tr>
                    @endforeach
                </tbody>
              </table>
              <form class="form-horizontal" role="form" action="{{route('pricing')}}" method="POST" >
                   {{ csrf_field() }}
                   <div class="row">
                        <div class="col-sm-6">
                            <label for="title" class="h6">Item Name</label>
                            <input type="text" id="title" class="form-control form-white" name="event_name" placeholder="Item Name">
                        </div>
                        <div class="col-sm-6">
                            <label for="website" class="h6">Amount(USD)</label>
                            <input type="number" name="amount" class="form-control form-white" placeholder="Amount">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary m-t-20">Save</button>
                </form>
            </div>
          </div>
        </div>
        <style>
            .detail-row{
                display:none;
            }
        </style>
        <script>
            $('.show-details-btn').on('click', function(e) {
                e.preventDefault();
				$(this).closest('tr').next().toggleClass('detail-row');
				$(this).find('.ace-icon').toggleClass('fa-angle-double-down').toggleClass('fa-angle-double-up');
			});
        </script>
@endsection