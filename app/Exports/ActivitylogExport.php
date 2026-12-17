<?php

namespace App\Exports;

use App\Models\Activitylog;
use Maatwebsite\Excel\Concerns\FromCollection;
use DB;

class ActivitylogExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        
        $articles =DB::table('activitylogs')
                ->join('users', 'users.id', '=', 'activitylogs.user_id')
                ->select('activitylogs.activity','activitylogs.created_at','users.name as created_by','users.email as created_by_email')
                ->get();
        return $articles;
    }
}
