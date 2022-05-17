<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ReceiverDetails extends Model
{
    //
    protected $fillable = [
        'fromemail','receivername','receiveraddress','receivercontactnumber','province','delivery_date',
        'municipality/city','payment_type','order_number','delivery_platform',
        'rider_name','rider_contactnumber','start_order_process','end_order_process'
    ];
}
