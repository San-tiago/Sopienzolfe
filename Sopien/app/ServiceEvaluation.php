<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ServiceEvaluation extends Model
{
    //
    protected $table = 'service_evaluations';

    protected $fillable = [
       'user_id',
       'star_rated',
       'comment',
      
    ];
}
