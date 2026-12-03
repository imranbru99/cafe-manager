<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CafeManagerDiary extends Model
{
    protected $table = 'b0885_diary';

    protected $fillable = ['witness_name', 'attachment_ref', 'next_step', 'follow_up_on', 'entry_body', 'severity'];

    protected $casts = ['follow_up_on' => 'date'];
}
