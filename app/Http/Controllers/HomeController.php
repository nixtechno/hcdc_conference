<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Models\User;
use Mail;
use App\Models\Profile;
use App\Models\Sponsor;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use DB;
use PDF;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if (Auth::check()) {
            $getr = User::where('id', Auth::user()->id)->get()->first();
            // if ($getr['role'] == 'Admin') {
            $id = Auth::user()->id;
            return redirect()->action('DashboardController@preindex');
            // } elseif ($getr['role'] == 'Receptionist') {
            //     $id = Auth::user()->id;
            //     return redirect()->action('DashboardController@staff');
            // } elseif ($getr['role'] == 'Speaker') {
            //     $id = Auth::user()->id;
            //     return redirect()->action('DashboardController@speaker');
            // } elseif ($getr['role'] == 'Media') {
            //     $id = Auth::user()->id;
            //     return redirect()->action('DashboardController@media');
            // } elseif ($getr['role'] == 'Sales') {
            //     $id = Auth::user()->id;
            //     return redirect()->action('DashboardController@sales');
            // } elseif ($getr['role'] == 'Account') {
            //     $id = Auth::user()->id;
            //     return redirect()->action('DashboardController@account');
            // } elseif ($getr['role'] == 'Floor') {
            //     $id = Auth::user()->id;
            //     return redirect()->action('DashboardController@floor');
            // }
        }
    }
    
    public function email()
    {
        
        function mailSent($userz){
        
        $qrCode = QrCode::size(200)->generate($userz->tracking_code);
        $base64QRCode = base64_encode($qrCode);
            
            
        $user = [
            'name' => $userz->title.' '.$userz->firstname.' '.$userz->lastname,
            'email' => strtolower($userz->email),
            'tracking_code' => $userz->tracking_code,
            'base64QRCode' => $base64QRCode,
            'type' => $userz->type
        ];
    
        
    
        $pdf = PDF::loadView('emails.qrcode_pdf', compact('user'));
    
        Mail::send([], [], function ($message) use ($user, $pdf) {
            $message->to($user['email'])
                ->subject('NIES 2024 '.strtoupper($user['type']).' REGISTRATION')
                ->attachData($pdf->output(), 'qrcode.pdf', [
                    'mime' => 'application/pdf',
                ]);
        });
        

      }
      
      
        // $sps = DB::table('sponsors')
        //       ->join('sponsor_create_fronts', 'sponsor_create_fronts.sponsor_id','=','sponsors.id')
        //       ->get();
               
        //       foreach($sps as $sp){
                   $profiles = DB::table('profiles')->where('tracking_code', 'SPA0c0Sd2C0pKlw0uAT')->get()->toArray();
                   
                   
                  //dd($profiles);
                   
                   foreach($profiles as $pro){
                        mailSent($pro);
                   }
                   
                   dd('done');
                   
            //   }
    }
}
