<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use DB;

class SearchController extends Controller {
    
    public function index() {
        
        return view('search.search');
        
    }
    
    public function searchs(Request $request){
        if($request->ajax()){
            $products=DB::table('temp_profiles')->where('email', $request->email)->pluck('email')->first();
            if($products){
                //$output = $products;
                return Response($products);
            }else{
                return Response('null');
            }
        }
    }
    
}