<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TncContents extends Model
{
    //
    protected $table = 'tnc_contents';

    protected $fillable = [
       'title_id',
       'content',
      
    ];
}
