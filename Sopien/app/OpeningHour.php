<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class OpeningHour extends Model
{
    //
    protected $table = 'opening_hours';

    protected $fillable = [
    
       'oh_mon_start',
       'oh_mon_end',
       'oh_tue_start',
       'oh_tue_end',
       'oh_wed_start',
       'oh_wed_end',
       'oh_thur_start',
       'oh_thur_end',
       'oh_fri_start',
       'oh_fri_end',
       'oh_sat_start',
       'oh_sat_end',
       'oh_sun_start',
       'oh_sun_end',
    ];
}
