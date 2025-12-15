<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Mail\Attachment;

class Message extends Model
{
    //
    protected $fillable = [
        'message',
        'sender_id',
        'reciver_id',
        'group_id',
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'reciver_id');
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }
}
