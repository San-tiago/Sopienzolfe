<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ContentTitle extends Model
{
    //
    protected $table = 'content_titles';

    protected $fillable = [
       'title',
    ];
}
