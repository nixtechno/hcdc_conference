<?php

namespace App\Exports;

use App\Models\Code;
use Maatwebsite\Excel\Concerns\FromCollection;
use DB;

class CodeExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        
        $articles =DB::table('codes')
                ->join('users', 'users.id', '=', 'codes.create_user_id')
                ->select('codes.generated_code','codes.qty','codes.type','codes.created_at as date_generated','codes.updated_at as date_edited' ,'users.name','users.email')
                ->get();
        return $articles;
    }
}
