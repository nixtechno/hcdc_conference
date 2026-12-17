<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nigeria International Energy Summit</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>
<body style="margin: 0; padding: 0; min-height: 100vh; display: flex; flex-direction: column;">
    <table style="width: 100%; border-collapse: collapse; flex: 1;">
        <tr>
            <!-- First Column with Image and Write-up -->
            <td style="width: 33.33%; text-align: center; padding: 10px;">
                <img src="{{ asset('2023/img/logo2.png') }}" style="max-width: 100%; height: auto;">
            </td>

            <!-- Second Column with Text -->
            <td style="width: 33.33%; text-align: center; padding: 10px;">
                <p>STATE HOUSE | Abuja Continental Hotel<br>ABUJA, NIGERIA<br>2ND FEB - 5TH FEB 2025</p>
            </td>

            <!-- Third Column with Two Images and Labels -->
            <td style="width: 14.67%; text-align: center; padding: 10px;">
                <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('coa.png'))) }}" style="max-width: 100%; height: auto;">
            </td>
            <td style="width: 18.67%; text-align: center; padding: 10px;">
                <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('nnpc2.jpeg'))) }}" style="max-width: 100%; height: auto;">
            </td>
        </tr>
    </table>

    <!-- Body Row with Lorem Ipsum Paragraph -->
    <div style="padding: 20px; flex: 1;">
        <p>
            Dear <b>{{ ucwords(strtolower($user['name'])) }}</b>, <br><br>
            Congratulations! Your registration is successful . Kindly pick up your badge at the registration venue - 
            
            <b>Abuja Continental Hotel</b>
            
            
            from 08:00hrs (8AM WAT)! on Monday 2ND February 2026.
            
            We look forward to 
            welcoming you at NIES
            2026.
            <br><br>
            <center><img src="data:image/png;base64,{{ $user['base64QRCode'] }}" alt="QR Code"></center>
            <br><br>
            Brevity Anderson
        </p>
    </div>

    <!-- Footer Section -->
    <footer style="text-align: center; padding: 10px; background-color: #4B5320; color: #fff;">
        <h6>Copyright &copy; <?php echo date("Y"); ?> Brevity Anderson, All Right Reserved.</h6>
        <h6>#4 Masuku close, Opp. 44 Durban Street, Ademola Adetokunbo Crescent. Abuja, Nigeria</h6>
    </footer>
</body>
</html>

