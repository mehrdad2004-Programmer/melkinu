<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MelkinuSaleDocs extends Model
{
    protected $table = "melkinu_sale_docs";
    
    protected $fillable = [
        "tr_code",
        "type",
        "id_no",
        "place_exp",
        "date",
        "time"
    ];
}
