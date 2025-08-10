<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KartablNotifModel extends Model
{
    protected $table = "kartabl_notifications";
    protected $fillable = [
        "content",
        "sender",
        "date",
        "time"
    ];
}
