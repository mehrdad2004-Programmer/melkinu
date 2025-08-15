<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\MelkinuSailingTechInfoModel;
use App\Models\MelkinuSailingAccessLogsModel;
use App\Models\MelkinuSailingWorkFlowModel;

class MelkinuSailingInfoModel extends Model
{
    protected $table = "melkinu_sailing_info";

    protected $fillable = [
        "owner_fname",
        "owner_lname",
        "owner_phone",
        "sailing_type",
        "land_type",
        "region",
        "province",
        "city",
        "street",
        "alley",
        "number",
        "room_no",
        "tr_code"
    ];

    public function tech_info(){
        return $this->hasOne(MelkinuSailingTechInfoModel::class, "tr_code", "tr_code");
    }

    public function access_info(){
        return $this->hasMany(MelkinuSailingAccessLogsModel::class, "tr_code", "tr_code");
    }

    public function work_info(){
        return $this->hasMany(MelkinuSailingWorkFlowModel::class, "tr_code", "tr_code");
    }

    public function reason_info(){
        return $this->hasOne(MelkinuSailingReasonsModel::class, "tr_code", "tr_code");
    }
}
