<?php

namespace App\Exports;

use App\Models\Profile;
use Maatwebsite\Excel\Concerns\FromCollection;

class ProfilesExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // Profile::all();
        // return Profile::all();
        // $data = Profile::select('email')->distinct()->get();
        // foreach($data as $tr){
        //     if($tr->email !== null){
        //         echo "add name=".strtolower($tr->email)." password=nies2023".'<br/>';
        //     }
        // }
        // die();
        return Profile::get();
        
        // return Profile::where('type','=','VIP')->get();
        
        
        // $profiles = Profile::join('delegate_carts', 'profiles.id', '=', 'delegate_carts.profile_id')->get();
            
            // return $profiles;
    }
}
