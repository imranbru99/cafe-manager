<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CafeManagerCrew extends Model
{
    protected $table = 'b0885_crew';

    protected $fillable = ['phone_no', 'hours_week', 'review_on', 'badge_code', 'emergency_name', 'language_name'];

    protected $casts = ['review_on' => 'date'];
}
