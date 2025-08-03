<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LocalMeeting extends Model
{
    //

    protected $table = 'local_meetings';


    protected $fillable = [
        'title'
    ];
}
