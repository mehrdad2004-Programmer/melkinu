<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MelkinuAccessLogsShoppingModel extends Model
{
    protected $table = "melkinu_access_logs_shopping";

    protected $fillable = [
        "tr_code",
        "date",
        "time",
        "ip_address",
        "user_agent",
        "status"
    ];

    public function shopping_access(){
        return $this->belongsTo(MelkinuShoppingInfoModel::class, "tr_code", "tr_code");
    }
}
