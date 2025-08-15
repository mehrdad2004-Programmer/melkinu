<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\MelkinuSailingInfoModel;

class MelkinuSailingReasonsModel extends Model
{
    protected $table = "melkinu_sailing_reasons";
    
    protected $fillable = [
        "reason",
        "new_sailing_info",
        "fast_sailing_price",
        "visiting_time",
        "sailing_deadline",
        "how_long_sailing",
        "customer_no",
        "not_sailing",
        "tr_code"
    ];

    public function reason_info(){
        return $this->belongsTo(MelkinuSailingInfoModel::class, "tr_code", "tr_code");
    }
}
