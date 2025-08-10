<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MelkinuReferLogsShoppingModel extends Model
{
    protected $table = "melkinu_refer_logs_shopping";

    protected $fillable = [
        "tr_code",
        "sender",
        "receptor",
        "date",
        "time"
    ];

    public function shopping_refer(){
        return $this->belongsTo(MelkinuShoppingInfoModel::class, "tr_code", "tr_code");
    }
}
