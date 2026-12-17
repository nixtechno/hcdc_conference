<?php

namespace App\Exports;

use App\Models\Transaxtn;
use Maatwebsite\Excel\Concerns\FromCollection;
use DB;

class TransaxtnExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        
        $articles =DB::table('transaxtns')
                ->get();
        return $articles;
    }
}
