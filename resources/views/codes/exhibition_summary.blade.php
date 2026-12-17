<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>N.I.P.S | Payment </title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat">
    <style>
        body{
            font-family: 'Montserrat';
        }
        @font-face{
            font-family: 'Montserrat';
            src: url('Montserrat-Light.ttf');
        }
        @font-face{
            font-family: 'Montserrat';
            font-weight: 'bold';
            src: url('Montserrat-Bold.ttf');
        }
        @font-face{
            font-family: 'Montserrat';
            src: url('Montserrat-Regular.ttf');
        }
        .invoice-parent{
            border: 0.3px solid #ccc;
            min-height: 100px
        }
        .invoice-header{
            background: black;
            padding: 25px 30px;
            height: auto;
        }
        .invoice-txt{
            color: #fff;
            font-family: Montserrat;
            text-transform: capitalize;
        }
        .invoice-sect{
            margin-top: 30px;
        }
        .invoice-sect h5{
            color: #fff;
            font-family: Montserrat
        }
        .invoice-sect h3{
            color: #fff;
            font-size: 15px;
            font-family: Montserrat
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
            font-weight: 900;
            font-family: Montserrat;
            text-align: center;
            text-transform: uppercase;
        }
        tbody tr td{
            text-align: center;
            font-size: 14px;
        }
    </style>
    <script>
        if ( window.history.replaceState ) {
          window.history.replaceState( null, null, window.location.href );
        }
    </script>
</head>
<body>
    <div class="d-flex justify-content-center" id="abc">
        <div class="col-lg-6 col-offset-3" id="editor">
            <div class="invoice-parent mb-5">
                <div class="invoice-header" style="background: rgb(5, 49, 5);">
                    <div class="row">
                        <div class="col-lg-6">
                            <h2 class="invoice-txt">Payment Summary</h2>
                            <div class="invoice-sect">
                                <h5>Booking Number</h5>
                                <h3>{{$summary['tracking_code']}}</h3>
                            </div>
                        </div>
                        <div class="col-lg-6 d-flex justify-content-center">
                            <img class="logo" src="{{asset('uploads/nies2022.png')}}" alt="">
                        </div>
                    </div>
                </div>
                <div class="details-info">
                    @if($summary['country'] == 'Nigeria')
                    <table class="table table-borderless table-striped">
                        <tbody>
                            <tr>
                    			<th>contact Name</th>
                    			<td>{{$summary['firstname']}} {{$summary['lastname']}}</td>
                    		</tr>
                    		<tr>
                    			<th>Email</th>
                    			<td>{{$summary['email']}}</td>
                    		</tr>
                    		<tr>
                    			<th>Booking Number</th>
                    			<td>{{$summary['tracking_code']}}</td>
                    		</tr>
                    		<!--<tr>-->
                    		<!--	<th>Organisation</th>-->
                    		<!--	<td></td>-->
                    		<!--</tr>-->
                    		<tr>
                        		<th><b>Subtotal</b></th>
                        		<td>NGN {{$cost[0]->price*$conv[0]->rate}}</td>
                    		</tr>
        		            <tr>
                        		<th><b>VAT 7.5%</b></th>
                        		<td>NGN {{$cost[0]->price * 0.075 * $conv[0]->rate}}</td>
                    		</tr>
                    		<tr>
                        		<th><b>Total Amount Payable</b></th>
                        		<td width="50%">NGN {{number_format($cost[0]->price * 0.075*$conv[0]->rate + $cost[0]->price*$conv[0]->rate,2)}}</td>
                            </tr>
                        </tbody>
                    </table>
                    @else
                    <table class="table table-borderless table-striped">
                        <tbody>
                            <tr>
                    			<th>contact Name</th>
                    			<td>{{$summary['firstname']}}</td>
                    		</tr>
                    		<tr>
                    			<th>Email</th>
                    			<td>{{$summary['email']}}</td>
                    		</tr>
                    		<tr>
                    			<th>Booking Number</th>
                    			<td>{{$summary['tracking_code']}}</td>
                    		</tr>
                    		<!--<tr>-->
                    		<!--	<th>Organisation</th>-->
                    		<!--	<td></td>-->
                    		<!--</tr>-->
                    		<tr>
                        		<th><b>Subtotal</b></th>
                        		<td>USD {{$cost[0]->price}}</td>
                    		</tr>
        		            <tr>
                        		<th><b>VAT 7.5%</b></th>
                        		<td>USD {{number_format($cost[0]->price * 0.075,2)}}</td>
                    		</tr>
                    		<tr>
                        		<th><b>Total Amount Payable</b></th>
                        		<td width="50%">USD {{number_format($cost[0]->price * 0.075 + $cost[0]->price,2)}}</td>
                            </tr>
                        </tbody>
                    </table>
                    @endif
                </div>
               @if($summary['country'] == 'Nigeria')
                <form method="POST" action="{{ route('pay') }}">
                    <input type="hidden" value="{{$summary['email']}}" required class="form-control form-white" name="email">
                    <input type="hidden" name="amount" value="{{($cost[0]->price * 0.075* $conv[0]->rate + $cost[0]->price * $conv[0]->rate)*100}}">
                    <input type="hidden" name="quantity" value="1">
                    <input type="hidden" name="metadata" value="{{ json_encode($array = ['tracking_code' => $summary['tracking_code'], 'profile_id'=>$temp_profile[0]->id]) }}" > 
                    {{ csrf_field() }}
                    <div class="d-flex justify-content-center">
                        <a class="btn btn-danger mb-4 mr-3" style="color: white;padding: 10px 40px" onclick="window.history.go(-1); return false;"><i class="fa fa-arrow-left"></i>Back</a>
                        <button class="btn btn-primary mb-4">Card Payment</button>
                    </div>
                </div>
                </form>
                @else
                <form method="POST" action="{{ route('stripepre') }}">
                    {{ csrf_field() }}
                    <input type="hidden" value="{{$summary['email']}}" required class="form-control form-white" name="email">
                    <input type="text" hidden value="{{ number_format($cost[0]->price * 0.075 + $cost[0]->price, 2)}}" name="amount" />
                    <input type="hidden" name="metadata" value="{{ json_encode($array = ['tracking_code' => $summary['tracking_code'], 'profile_id'=>$temp_profile[0]->id ]) }}" />
                    <div class="d-flex justify-content-center">
                         <input type="number" name="receipt_number" value="{{$temp_profile[0]->id}}" hidden />
                        <a class="btn btn-danger mb-4 mr-3" style="color: white;padding: 10px 40px" onclick="window.history.go(-1); return false;"><i class="fa fa-arrow-left"></i>Back</a>
                        <button class="btn btn-primary mb-4">Card Payment</button>
                    </div>
                <form/>
                
                @endif
            </div>
        </div>
    </div>
    
    <!--<div class="d-flex justify-content-center">-->
    <!--    <div class="col-lg-6 col-offset-3">-->
    <!--        <div class="invoice-parent mb-5">-->
    <!--            <div class="invoice-header" style="background: rgb(5, 49, 5);">-->
    <!--                <div class="row">-->
    <!--                    <div class="col-lg-12">-->
    <!--                        <div class="invoice-sect">-->
    <!--                            <h5 style="color: #fff">-->
    <!--                                Kindly pen down your booking number-->
    <!--                            </h5>-->
    <!--                        </div>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->
    
    
</body>
</html>