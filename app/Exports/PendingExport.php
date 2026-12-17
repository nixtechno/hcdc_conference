<?php

namespace App\Exports;

use App\Models\Temp_profile;
use Maatwebsite\Excel\Concerns\FromCollection;

class PendingExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Temp_profile::all();
    }
}
