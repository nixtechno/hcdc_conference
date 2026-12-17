<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>N.I.P.S | Payment </title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <style>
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
        .invoice-sect h6{
            color: #d1d1d1;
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
        }
        .table td, .table th {
            padding: .65em;
        }
        .table th{
            font-family: inv-bold;
            color: #3f3f3f;
            text-transform: capitalize;
            font-size: 13px;
            font-weight: 900;
        }
    </style>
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
                                <h6>12345678</h6>
                            </div>
                        </div>
                        <div class="col-lg-6 d-flex justify-content-center">
                            <img class="logo" src="{{asset('uploads/nies2022.png')}}" alt="">
                        </div>
                    </div>
                </div>

                <div class="details-info">
                    
                    <table class="table table-borderless">
                        <tbody>
                            <thead>
                                <th>TITLES</th>
                                <th>VALUES</th>
                            </thead>
                            <tr>
                                <th>FULL NAME</th>
                                <th>1</th>
                            </tr>
                            <tr>
                                <th>EMAIL</th>
                                <th>1</th>
                            </tr>
                            <tr>
                                <th>BOOKING NUMBER</th>
                                <th>1</th>
                            </tr>
                            <tr>
                                <th>ORGANIZATION</th>
                                <th>1</th>
                            </tr>
                            <tr>
                                <th>CONTACT NUMBER</th>
                                <th>1</th>
                            </tr>
                            <tr>
                                <th>VAT 7.5%</th>
                                <th>0.75</th>
                            </tr>
                            <tr>
                                <th>TOTAL AMOUNT PAYABLE</th>
                                <th>1</th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>