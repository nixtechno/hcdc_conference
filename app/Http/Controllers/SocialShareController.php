<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SocialShareController extends Controller
{
    public function index()
    {
        $shareButtons = \Share::page(
            'https://reg.nigeriaenergysummit.com/social_media.jpg',
            'Nigeria International Energy Summit 2023'
        )
        ->facebook()
        ->twitter()
        ->linkedin()
        ->telegram()
        ->whatsapp();
  
  
        return view('socialshare', compact('shareButtons'));
    }
    
    public function banner()
    {
        return redirect()->to('https://reg.nigeriaenergysummit.com/social_media.jpg');
    }
}
