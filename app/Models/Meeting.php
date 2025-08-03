<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    //

    protected $table = 'meetings';


    protected $fillable = [
        'title',
        'body',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'local_id',
        'status'
    ];

    // public function locations()
    // {
    //     return $this->hasMany(LocalMeeting::class);
    // }


    public function pinMembers()
    {
        return $this->hasMany(PinMermber::class);
    }

    public function members()
    {
        return $this->belongsToMany(Member::class, 'pin_members', 'meeting_id', 'member_id');
    }


}
