<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MelkinuSailingDocsModel extends Model
{
    protected $table = "melkinu_sailing_docs";

    protected $fillable = [
        "tr_code",
        "id_card",
        "id_no",
        "place_exp"
    ];
}
