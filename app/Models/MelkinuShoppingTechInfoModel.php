<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MelkinuShoppingTechInfoModel extends Model
{
    protected $table = "melkinu_shopping_tech_info";

    protected $fillable = [
        "meter",
        "bed_roo_no",
        "building_age",
        "sanad_status",
        "land_property",
        "room_per_floor",
        "land_direction",
        "pay_type",
        "chash_budget",
        "beianeh",
        "tahator",
        "tr_code"
    ];

    public function shopping_tech(){
        return $this->belongsTo(MelkinuShoppingInfoModel::class, "tr_code", "tr_code");
    }
}
