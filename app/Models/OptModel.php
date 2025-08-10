<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OptModel extends Model
{
    protected $table = "opt";

    protected $fillable = [
        "phone_no",
        "code",
        "date",
        "time"
    ];
}
