<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PinMermber extends Model
{
    //
    protected $table = 'pin_members';

    protected $fillable = [
        'meeting_id',
        'member_id',
    ];
}

