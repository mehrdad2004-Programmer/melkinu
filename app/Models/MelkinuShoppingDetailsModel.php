<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MelkinuShoppingDetailsModel extends Model
{
    protected $table = "melkinu_shopping_details";

    protected $fillable = [
        "shop_reason",
        "commission_price",
        "visit_time",
        "shopping_deadline",
        "shopping_duration",
        "visiting_no",
        "not_shopping_reason",
        "current_address",
        "job",
        "tr_code",
    ];

    public function shopping_details(){
        return $this->belongsTo(MelkinuShoppingInfoModel::class, "tr_code", "tr_code");
    }
}
