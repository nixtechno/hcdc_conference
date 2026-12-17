<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use DB;
use Auth;
use Redirect;
use App\Models\User;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Mail;
use PDF;

class EmailController extends Controller
{
    
   public function mail()
   {
        // $user = User::find(13)->toArray();
        
        $qrCodeData = '321lkknduw';
         $qrCode = QrCode::size(200)->generate($qrCodeData);
        $base64QRCode = base64_encode($qrCode);
            
            
        $user = [
            'name' => 'Oluwafemi Oluwole',
            // 'email' => 'oluwafemi.oluwole@gmail.com',
            'email' => 'sir.kingslex@gmail.com',
            'base64QRCode' => $base64QRCode,
        ];
    
        $pdf = PDF::loadView('emails.qrcode_pdf', compact('user'));
    
        Mail::send([], [], function ($message) use ($user, $pdf) {
            $message->to($user['email'])
                ->subject('N.I.E.S Registration')
                ->attachData($pdf->output(), 'qrcode.pdf', [
                    'mime' => 'application/pdf',
                ]);
        });
        
        
        
        
        // Mail::send('emails.qrcode', ['user' => $user], function ($message) use ($user, $tempFilePath) {
        //         $message->to($user['email']);
        //         $message->subject('N.I.E.S Registration');
                
        //         // Attach the QR code image to the email
        //         $message->attach($tempFilePath, [
        //             'as' => 'qrcode.png',
        //             'mime' => 'image/png',
        //         ]);
        //     });
    
        //     // Delete the temporary file after sending the email
        //     unlink($tempFilePath);
    
            return 'Email sent with QR code!';
    }
}
