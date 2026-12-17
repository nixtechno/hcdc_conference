<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Catalog_payment extends Model
{
    protected $fillable = [
        'email', 'amount', 'references','paymentstatus', 'gatewayresponse', 'paymentchannel', 'currency',
        'ip_address', 'authorization_code', 'bank', 'country_code', 'signature', 'payment_date',
    ];
}
