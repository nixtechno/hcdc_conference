<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice | Design</title>
    <!--Favicon-->
	<link rel="icon" href="{{ asset('brev2/favicon.png')}}" type="image/png" sizes="16x16">
	
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat">
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.3/jspdf.min.js"></script>
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>
    <style>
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
            font-family: Montserrat;
            font-weight: bold;
            text-transform: capitalize;
        }
        .invoice-sect{
            margin-top: 30px;
        }
        .invoice-sect h5{
            color: #fff;
            font-family: Montserrat;
            font-weight: 200;
        }
        .invoice-sect h6{
            color: #d1d1d1;
            font-size: 15px;
            font-family: Montserrat
        }
        
        .confirmation{
            height:150px;
            width: 160px;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            background-image: url("{{ asset('assets/images/confirm.png') }}");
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
            font-family: Montserrat;
            font-weight: 900;
            font-size: 15px;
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
            font-size: 13px;
            font-weight: 900;
        }
    </style>
</head>
<body>
    
    <div class="w-100 d-flex justify-content-center mb-5">
        <div class="d-flex justify-content-center mb-2">
            <a href="https://nigeriaenergysummit.com/" class="btn btn-success mt-5">Finish</a>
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
                                <h2 class="invoice-txt">invoice</h2>
                                <div class="invoice-sect">
                                    <h5>Booking Number</h5>
                                    <h6>{{$getdetails[0]->tracking_code}}</h6>
                                </div>
                                <div class="invoice-sect">
                                    <h5>Date/Time</h5>
                                    <h6>{{$getdetails[0]->created_at}}</h6>
                                </div>
                                
                                <div class="invoice-sect">
                                    <h5 style="color:white;" class="highlighted"><b>Bill from Brevity Anderson</b></h5>
                                </div>
                                
                            </div>
                            <div class="col-lg-6 d-flex justify-content-center">
                                <img class="logo" src="{{asset('uploads/nies2022.png')}}" alt="">
                            </div>
                        </div>
                    </div>

                    <div class="details-info">
                        <div class="row">
                            <div class="col-lg-6">
                                
                                <div class="details-parent">
                                    
                                    <h5 class="highlighted"><b>Head Office</b></h5>
                                    <p style="color:black;">
                                        MAYFAIR, LONDON <br>
                                        15 Stratton Street, <br>
                                        W1J 8LQ United Kingdom
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="details-parent">
                                    <h5 class="highlighted"><b>Booking Number</b></h5>
                                    <p style="color:black;">
                                
                                
                                
                                {{$getdetails[0]->tracking_code}}
                                
                               
                                </p>
                                    <h5 class="highlighted"><b>Email</b></h5>
                                    <p style="color:black;">
                                        accounts@brevityanderson.com
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="details-parent">
                                    <h5 class="highlighted"><b>Country Office</b></h5>
                                    <p style="color:black;">
                                        4 Masuku Close, opp 44 Durban Street.<br> 
                                        Ademola Adetokunbo Crescent .<br>Abuja, Nigeria
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="details-parent">
                                    <h5 class="highlighted"><b>Phone Numbers</b></h5>
                                    <p style="color:black;">
                                        +234 803 734 7227 <br>
                                        +234 802 611 7708
                                    </p>
                                </div>
                            </div>
                            
                            
                           
                            <div class="col-lg-6">
                            <div class="details-parent">
                                <h5 class="highlighted"><b>Bank Details</b></h5>
                                <p style="color:black;">{{ $getdetails[0]->location === "Nigeria" ? "Zenith Bank" : "Lloyd's Bank(International)" }}</p>
                                <p style="color:black;">Acc Name: Brevity Anderson Trade Advisory</p>
                                <p style="color:black;">Acc Number: {{ $getdetails[0]->location === "Nigeria" ? "101 568 2623" : "11 93 14 90" }}</p>
                                <p style="color:black;">Sort Code: {{ $getdetails[0]->location === "Nigeria" ? "057-210018" : "30-91-91" }}</p>
                                <p style="color:black;">{{ $getdetails[0]->location === "Nigeria" ? " " : "B/C: LOYDGB21456" }}</p>
                                <p style="color:black;">{{ $getdetails[0]->location === "Nigeria" ? " " : "IBAN: GB55 LOYD 3091 91 11 9314 90" }}</p>
                            </div>
                        </div>
                        @if($getdetails[0]->paymentstatus =="success")
                        <div class="col-lg-6">
                            <img class="confirmation" src="{{asset('assets/images/confirm.png')}}" alt="">
                        </div>
                        @else
                        
                        @endif
                        </div>
                        
                        
                        <table class="table table-borderless table-striped mt-5">
                        <tbody>
                        <thead>
                            <th>S/N</th>
                            <th>Full Name</th>
                            <th>Pass Type</th>
                            <th>Qty</th>
                            <th>Unit price {{ $getdetails[0]->currency }}</th>
                            <th>Total</th>
                        </thead>
                        
                        
                        <?php $i = 1; ?>
                            @foreach($getdetails as $confirm)
                        <tr>
                            <th>{{$i++}}</th>
                            <th>{{$confirm->firstname}} {{$confirm->lastname}}</th>
                            <th>{{$confirm->type}}</th>
                            <th>1</th>
                    <th> {{ number_format($confirm->amount, 2) }}</th>
                            <th> {{ number_format($confirm->amount, 2) }}</th>
                        </tr>
                        @endforeach
                        <?php   $vat = $getdetails[0]->amount * 0.075;?>
                        <tr>
                          <th>{{$i++}}</th>
                            <th>7.5% VAT</th>
                             <th></th>
                              <th></th>
                            <th></th>
                            <th> {{ number_format($vat, 2)  }}</th>
                        </tr>
                        <?php   $grand = $getdetails[0]->amount + $vat;?>
                        <tr>
                            
                            <th></th>
                            <th>Grand Total</th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th>{{number_format($grand, 2)}}</th>
                        </tr>
                        </tbody>
                    </table>
                    
                          
                    </div>
                
                </div>
                    <!-- Page 2 -->
                <div class="invoice-parent mb-5">
                    
                    <div class="invoice-header" style="background: rgb(3, 78, 3); color:#ffffff; font-size:20px;">
                        <div class="row">
                            <div class="col-lg-12 justify-content-center">
                                <div class="ml-3 d-flex"><b></b></div>
                                <div>Kindly upload proof of payment and track your registration status using your booking number - <strong> {{$getdetails[0]->tracking_code}}</strong>
                                <p>A confirmation mail will be sent to your registered email after you have successfully uploaded your proof of payment.
                                    </p></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="details-info">
                        
                        
                      
                    </div>
                
                </div>
                
            </div>
        </div>
    </div>
    
</body>

<script type="text/javascript">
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
            pdf.save("HTML-Document.pdf");
        });
    };
</script>
</html>