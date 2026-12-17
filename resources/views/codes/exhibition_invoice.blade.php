<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice | Reserve Room</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.3/jspdf.min.js"></script>
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat">
    <style>
        body{
            font-family: Montserrat;
        }
        .invoice-parent{
            border: 0.3px solid #ccc;
            min-height: 100px;
            margin-top: auto
        }
        .invoice-header{
            background: black;
            padding: 25px 30px;
            height: auto;
        }
        .invoice-txt{
            color: #fff;
            font-family: Montserrat;
            font-weight: bold;
            text-transform: capitalize;
        }
        .invoice-sect{
            margin-top: 30px;
        }
        .invoice-sect h5{
            color: #fff;
            font-family: Montserrat
        }
        .invoice-sect h6{
            color: #d1d1d1;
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
            font-family: Montserrat;
            font-size: 15px;
            font-weight: bold
        }
        .details-parent p{
            color: rgb(158, 158, 158);
            font-family: Montserrat;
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
            font-family: Montserrat;
            font-size: 11px;
        }
        .table td, .table th {
            padding: .65em;
        }
        .table th{
            font-family: Montserrat;
            color: #3f3f3f;
            text-transform: capitalize;
            font-weight: bold;
            font-size: 13px;
            font-weight: 900;
        }
        .cl-white{
            color: white
        }
    </style>
</head>
    <script>
        if ( window.history.replaceState ) {
          window.history.replaceState( null, null, window.location.href );
        }
    </script>
<body>
    
    <div class="w-100 d-flex justify-content-center mb-5">
        <div class="d-flex justify-content-center mb-2">
            <a href="{{url('exhibition_done')}}" class="btn btn-success mt-5">Finish</a>
            <button class="btn btn-primary ml-3 mt-5" onclick="getPDF()">Save as PDF</button>
        </div>
    </div>
    
    <div class="">
        <div class="d-flex justify-content-center">
            <div class="col-lg-6 canvas_div_pdf" id="editor">
                <div class="invoice-parent mb-5">
                    <div class="invoice-header" style="background: rgb(3, 78, 3);">
                        <div class="row">
                            <div class="col-lg-6">
                                <h2 class="invoice-txt">Invoice</h2>
                                <div class="invoice-sect">
                                    <h5>Booking Number</h5>
                                    <h6>{{$summary[0]->tracking_code}}</h6>
                                </div>
                                <div class="invoice-sect">
                                    <h5>Date</h5>
                                    <h6>{{$summary[0]->created_at}}</h6>
                                </div>
                                <div class="invoice-sect">
                                    <h5 class="highlighted">bill from brevity anderson</h5>
                                </div>
                            </div>
                            <div class="col-lg-6 d-flex justify-content-center">
                                <img class="logo" src="{{asset('uploads/nies2022.png')}}" alt="N.I.E.S LOGO">
                            </div>
                        </div>
                    </div>

                    <div class="details-info">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="details-parent">
                                    <h5 class="highlighted">Address</h5>
                                    <p>
                                        4 masuku close, opp 44 durban street. Ademola adetokunbo crescent .<br>Abuja, Nigeria
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="details-parent">
                                    <h5 class="highlighted">Booking Number</h5>
                                    <p>
                                        {{$summary[0]->tracking_code}}
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="details-parent">
                                    <h5 class="highlighted">Phone Number</h5>
                                    <p>
                                        +234 803 734 7227
                                    </p>
                                </div>
                            </div>
                            
                            <div class="col-lg-6">
                                <div class="details-parent">
                                    <h5 class="highlighted">Email</h5>
                                    <p>
                                        accounts@brevityanderson.com
                                    </p>
                                </div>
                            </div>
                            
                            @if($summary[0]->country !== 'Nigeria')
                            <!-- for international payment -->
                            <div class="col-lg-6">
                                <div class="details-parent">
                                    <h5 class="highlighted">Bank Details(International)</h5>
                                    
                                     <p>Zenith Bank</p>
                                    <p>Acc Name: Brevity Anderson Trade Advisory</p>
                                    <p>Acc Number NGN: 507 083 1945</p>
                                    <p>Sortcode: 057-210018</p>
                                    <p>Swift: ZEIBNGLA</p>
                                    
                                    
                                    <!--<p>Lloyd's Bank</p>-->
                                    
                                    <!--<p>Acc Name: Brevity Anderson Trade Advisory</p>-->
                                    <!--<p>Acc Number: 11 93 14 90</p>-->
                                    <!--<p>Sort Code: 30-91-91</p>-->
                                    <!--<p>B/C: LOYDGB21456</p>-->
                                    <!--<p>IBAN: GB55 LOYD 3091 91 11 9314 90</p>-->
                                </div>
                            </div>
                            <!-- for international payment -->

                            @else
                            <!-- for local payment -->
                            <div class="col-lg-6">
                                <div class="details-parent">
                                    <h5 class="highlighted">Bank Details (Nigeria)</h5>
                                    <p>Zenith Bank</p>
                                    <p>Acc Name: Brevity Anderson Trade Advisory</p>
                                    <p>Acc Number NGN: 101 568 2623</p>
                                </div>
                            </div>
                            <!-- for local payment -->
                            @endif
                        </div>
                        @if($summary[0]->country == 'Nigeria')
                        <table class="table table-borderless mt-5">
                            <tbody>
                            <thead>
                                <th>Name</th>
                                <th>qty</th>
                                <th>Vat</th>
                            </thead>
                            <tr>
                                <th>Price</th>
                                <th>1</th>
                                <th>NGN {{number_format(($cost[0]->price)*$conv[0]->rate)}}</th>
                            </tr>
                            <tr>
                                <th>Vat</th>
                                <th>1</th>
                                <th>NGN {{number_format(($cost[0]->price * 0.075)*$conv[0]->rate)}}</th>
                            </tr>
                            <tr>
                                <th>Grand Total</th>
                                <th>- - - - -</th>
                                <th>NGN {{number_format((($cost[0]->price * 0.075)*$conv[0]->rate)+ ($cost[0]->price)*$conv[0]->rate)}}</th>
                            </tr>
                            </tbody>
                        </table>
                        @else
                        <table class="table table-borderless mt-5">
                            <tbody>
                            <thead>
                                <th>Name</th>
                                <th>qty</th>
                                <th>Amount</th>
                            </thead>
                            <tr>
                                <th>Price</th>
                                <th>1</th>
                                <th>USD {{number_format(($cost[0]->price),2)}}</th>
                            </tr>
                            <tr>
                                <th>Vat</th>
                                <th>1</th>
                                <th>USD {{number_format(($cost[0]->price * 0.075), 2)}}</th>
                            </tr>
                            <tr>
                                <th>Grand Total</th>
                                <th>- - - - -</th>
                                <th>USD {{number_format((($cost[0]->price * 0.075))+ ($cost[0]->price),2)}}</th>
                            </tr>
                            </tbody>
                        </table>
                        @endif
                        
                    </div>
                
                </div>
                <div class="invoice-parent mb-5" style="margin-top: 150px">
                    <div class="invoice-header" style="background: rgb(3, 78, 3);">
                        <div class="col-lg-12">
                            <div class="invoice-sect">
                                <p class="cl-white">
                                    This reservation expires in 24 hours(1 day). 
                                    kindly upload evidence of payment. Your reserved space will be 
                                    authenticated once your payment is confirmed.
                                    <br><b>Also note your booking number to track your reservation.</b>
                                    <br>
                                    <b>Your reservation will expire on {{date("M jS, Y", strtotime($summary[0]->reserved_to_date))}}</b>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</body>

<script type="text/javascript">
    function generate_token(length){
        var a = "1234567890".split("");
        var b = [];  
        for (var i=0; i<length; i++) {
            var j = (Math.random() * (a.length-1)).toFixed(0);
            b[i] = a[j];
        }
        return b.join("");
    }
    
    function getPDF(){
        var HTML_Width = $(".canvas_div_pdf").width();
        var HTML_Height = $(".canvas_div_pdf").height();
        var top_left_margin = 15;
        var PDF_Width = HTML_Width+(top_left_margin*2);
        var PDF_Height = (PDF_Width*1.5)+(top_left_margin*2);
        var canvas_image_width = HTML_Width;
        var canvas_image_height = HTML_Height;

        var totalPDFPages = Math.ceil(HTML_Height/PDF_Height)-1;
        // scale is the best
        // scale: 2 or dpi: 144,
        html2canvas($(".canvas_div_pdf")[0],{scale: 2,allowTaint:true}).then(function(canvas) {
            canvas.getContext('2d');
            console.log(canvas.height+"  "+canvas.width);
            var imgData = canvas.toDataURL("image/png", 1.0);
            var pdf = new jsPDF('p', 'pt',  [PDF_Width, PDF_Height]);
            pdf.addImage(imgData, 'PNG', top_left_margin, top_left_margin,canvas_image_width,canvas_image_height);
            for (var i = 1; i <= totalPDFPages; i++) {
                pdf.addPage(PDF_Width, PDF_Height);
                pdf.addImage(imgData, 'PNG', top_left_margin, -(PDF_Height*i)+(top_left_margin*4),canvas_image_width,canvas_image_height);
            }
            pdf.save(generate_token(7)+"_reserve_invoice_room.pdf");
        });
    };
</script>
</html>