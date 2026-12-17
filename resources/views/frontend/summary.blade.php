<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nigeria International Energy Summit | Payment </title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat">
    <style>
        body{
            font-family: 'Montserrat';
        }
        @font-face{
            font-family: inv;
            src: url('Montserrat-Light.ttf');
        }
        @font-face{
            font-family: inv-bold;
            src: url('Montserrat-Bold.ttf');
        }
        @font-face{
            font-family: inv-reg;
            src: url('Montserrat-Regular.ttf');
        }
        .invoice-parent{
            border: 0.3px solid #ccc;
            min-height: 300px
        }
        .invoice-header{
            background: black;
            padding: 25px 30px;
            height: auto;
        }
        .invoice-txt{
            color: #fff;
            font-family: inv-bold;
            text-transform: capitalize;
        }
        .invoice-sect{
            margin-top: 30px;
        }
        .invoice-sect h5{
            color: #fff;
            font-family: inv-reg
        }
        .invoice-sect h3{
            color: #fff;
            font-size: 15px;
            font-family: inv
        }

        .details-info{
            padding: 10px 25px;
            padding-top: 40px;
        }
        .details-parent{
            margin-top: 0px;
        }
        .highlighted{
            color: black;
            text-transform: capitalize;
            font-family: inv-bold;
            font-size: 15px;
        }
        .details-parent p{
            color: rgb(158, 158, 158);
            font-family: inv;
            text-transform: capitalize;
            font-size: 14px;
            padding-top: -10px;
            margin-top: -10px;
        }
        .logo{
            height: 150px;
            border-radius: 50%;
            width: 150px
        }
        .table-box{
            padding-top: 15px;
            margin-left: 10px;
            margin-right: 10px;
        }
        .table-box.line{
            border-bottom: solid 1px rgba(223, 223, 223, 0.774);
        }
        .table thead th{
            text-transform: uppercase;
            font-family: inv;
            font-size: 11px;
            text-align: center;
        }
        .table td, .table th {
            padding: .65em;
        }
        .table th{
            color: #3f3f3f;
            text-transform: capitalize;
            font-size: 14px;
            font-weight: bold;
            font-family: Montserrat;
            text-align: center;
            text-transform: uppercase;;
            min-width: 40% !important;
        }
        tbody tr td{
            text-align: center;
            font-size: 14px
        }
    </style>
</head>
<body>
    <div class="d-flex justify-content-center">
        <div class="col-lg-6 col-offset-3" id="editor">
            <div class="invoice-parent mb-5">
                <div class="invoice-header" style="background: rgb(5, 49, 5);">
                    <div class="row">
                        <div class="col-lg-6">
                            <h2 class="invoice-txt">Payment Summary</h2>
                            <div class="invoice-sect">
                                <h5>Booking Number</h5>
                                <h3>{{$summ->tracking_code}}</h3>
                            </div>
                        </div>
                        <div class="col-lg-6 d-flex justify-content-center">
                            <img class="logo" src="{{asset('uploads/nies2022.png')}}" alt="">
                        </div>
                    </div>
                </div>
                

                <div class="details-info">
                    
                    <table class="table table-borderless table-striped">
                        <tbody>
                            <tr>
                    			<th>Organisation</th>
                    			<td>{{$summ->organisation}}</td>
                    			<td></td>
                    		</tr>
                    			<th>Booking Number</th>
                    			<td>
                    			    <?php $tracking_code = $summ->tracking_code;?>
                    			    {{$summ->tracking_code}}
                    			 </td>
                    			<td></td>
                    		</tr>                    	
                    		@foreach($usersum as $usersuming)
                            <tr>
                    			<th>Full Name</th>
                    			<td>{{$usersuming['firstname'].' '.$usersuming['lastname'] }} </td>
                    			<td>{{ $usersuming['pass_type']}}   {{ $usersuming['price']}} </td>
                    		</tr>
                    		<tr>
                    			<th>Email</th>
                    			<td>{{$usersuming['email'] }}</td>
                    			<td></td>
                    		</tr>
                    
		                   
		                @endforeach   
		           
                    <?php $i = 1; ?>
                        @if($usersum[0]['pass_type'] === 'DELEGATE' OR $usersum[0]['pass_type'] === 'VIP' OR $usersum[0]['pass_type'] === 'NGA')
                        
                     
  <tr>                   @if(!empty($cartlist))
                            <th>Special Event</th>
                            <th></th>
                            <th>Amount per Special Event</th>
                        </tr>
                            @foreach($cartlist as $mycarts)
                            <tr> 
                            <th>  {{ $mycarts['name_of_event']  }} </th>
                            <th>{{ number_format($mycarts['unit_amount_of_event'],2) }} x {{ $mycarts['quantity'] }} </th>
                            <th>{{ number_format($mycarts['subamount'],2) }}</th>
                            </tr>
                        @endforeach
                        @endif
                        @endif
                        	
                  
        		            <tr>
                        		<th><b>Subtotal</b></th>
                        		<td></td>
                        		<td>{{ $delegates !== null ?  number_format($delegates[0]['cart_sub_total'] + $passtypesum[0]['sub_total'], 2)   : number_format($passtypesum[0]['sub_total'], 2) }}
                                </td>
        		            </tr>
                    		<tr>
                    		    <th><b>VAT 7.5%</b></th>
                    		    <td></td>
                                <td>
                    		       {{ $delegates !== null ?  number_format($delegates[0]['cart_vat'] + $passtypesum[0]['vat'], 2) : number_format($passtypesum[0]['vat'], 2) }}
                    		    </td>
                    		</tr>
                    		<tr>
                    		    <th><b>Total Amount Payable</b></th>
                                <td></td>
                    		    <td width="50%"> 
                    		        {{ $delegates !== null ?  $currencyex.' ' .  number_format($delegates[0]['cart_gtotal'] + $passtypesum[0]['total'], 2)  : "USD " .number_format($passtypesum[0]['total'], 2) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                    @if($location === "Nigeria")
                        <form method="POST" action="{{ route('pay') }}">{{ csrf_field() }}
                            <input type="hidden" value="{{$usersum[0]['email'] }}" required class="form-control form-white" name="email">
                            <input type="hidden" name="amount" value="{{ $delegates !== null ?  $delegates[0]['cart_card'] + $passtypesum[0]['card_total']  : number_format($passtypesum[0]['card_total'], 2) }}">
                            <input type="hidden" name="quantity" value="1">
                            <input type="hidden" name="metadata" value="{{ json_encode($array =['tracking_code' =>$tracking_code,'profile_id'=>$profileid['profile_id'],'type' =>'event_reg'] ) }}" > 
                            <div class="d-flex justify-content-center">
                                <a class="btn btn-danger mb-4 mr-3" style="color: white;padding: 10px 40px" onclick="window.history.go(-1); return false;"><i class="fa fa-arrow-left"></i>Back</a>
                                <button class="btn btn-primary mb-4">Card Payment</button>
                            </div>
                            </div>
                        </form>
                    @endif
                    
                    
                    @if($location !== "Nigeria")
                        <form method="POST" action="{{ route('pay') }}">
                            @csrf
                            <input type="hidden" value="{{$usersum[0]['email'] }}" required class="form-control form-white" name="email">
                            <input type="hidden" name="amount" value="{{ $delegates !== null ?  $delegates[0]['cart_card'] + $passtypesum[0]['card_total']  : number_format($passtypesum[0]['card_total'], 2) }}">
                            <input type="hidden" name="quantity" value="1">
                            <input type="hidden" name="currency" value="USD">
                            <input type="hidden" name="metadata" value="{{ json_encode($array =['tracking_code' =>$tracking_code,'profile_id'=>$profileid['profile_id'],'type' =>'event_reg'] ) }}" > 
                            <div class="d-flex justify-content-center">
                                <a class="btn btn-danger mb-4 mr-3" style="color: white;padding: 10px 40px" onclick="window.history.go(-1); return false;"><i class="fa fa-arrow-left"></i>Back</a>
                                <button class="btn btn-primary mb-4">Card Payment</button>
                            </div>
                            </div>
                        </form>
                    @endif
                    
                 @if($location !== 'Nigeria' & $reg_type !== "NGA")
                <!--{{-- <form method="POST" action="{{ route('stripepre') }}"> --}}-->
                
                <!--<table border="0" cellpadding="10" cellspacing="0" align="center"><tr><td align="center"></td></tr><tr><td align="center"><a href="https://www.paypal.com/in/webapps/mpp/paypal-popup" title="How PayPal Works" onclick="javascript:window.open('https://www.paypal.com/in/webapps/mpp/paypal-popup','WIPaypal','toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=yes, width=1060, height=700'); return false;"><img src="https://www.paypalobjects.com/webstatic/mktg/Logo/pp-logo-200px.png" border="0" alt="PayPal Logo"></a></td></tr></table>-->
                <!--{{-- <br><form method="post" action="{{ route('payment') }}"> --}}-->
                <!--    <br><form method="post" action="{{ route('payme') }}">-->
                <!--    {{ csrf_field() }}-->
                <!--    <input type="hidden" value="{{$usersum[0]['email']}}" required class="form-control form-white" name="email">-->
                <!--    <input type="text" hidden value="{{ $delegates !== null ?  $delegates[0]['cart_gtotal'] + $passtypesum[0]['total']  : number_format($passtypesum[0]['total'], 2) }}" name="amount" />-->
                <!--    <div class="d-flex justify-content-center">-->
                <!--        <input type="hidden" name="myresources" value="{{ json_encode($array =['tracking_code' =>$tracking_code,'profile_id'=>$profileid['profile_id'],'type' =>'event_reg'] ) }}" >-->
                <!--        <input type="number" name="profile_id" value="{{ $profileid['profile_id'] }}" hidden />-->
                <!--        <input type="text" name="tracking_code" value="{{ $tracking_code }}" hidden />-->
                <!--        <a class="btn btn-danger mb-4 mr-3" style="color: white;padding: 10px 40px" onclick="window.history.go(-1); return false;"><i class="fa fa-arrow-left"></i>Back</a>-->
                <!--        <button class="btn btn-primary mb-4">Card Payment</button>-->
                <!--    </div>-->
                <!--<form/>-->
                <!--<a href="{{ route('payment') }}" class="btn btn-success">Pay $100 from Paypal</a>-->
                @endif
            </div>
        </div>
    </div>
    
</body>
</html>