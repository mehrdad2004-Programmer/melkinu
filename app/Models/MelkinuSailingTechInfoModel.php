<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\MelkinuSailingInfoModel;

class MelkinuSailingTechInfoModel extends Model
{
    protected $table = "melkinu_tech_info";

    protected $fillable = [
        "meter",
        "floor_meter",
        "balconey_meter",
        "dahane_meter",
        "bed_room_no",
        "building_age",
        "license_status",
        "land_property",
        "floor_no",
        "room_per_floor",
        "direction",
        "cash_budget",
        "rebuild",
        "cooling",
        "heating",
        "floor_type",
        "wc",
        "total_price",
        "price_per_meter",
        "tr_code"
    ];

    public function tech_info(){
        return $this->belongsTo(MelkinuSailingInfoModel::class, "tr_code", "tr_code");
    }
}
