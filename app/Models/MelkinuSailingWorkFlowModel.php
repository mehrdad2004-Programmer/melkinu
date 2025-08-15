<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\MelkinuSailingInfoModel;

class MelkinuSailingWorkFlowModel extends Model
{
    protected $table = "melkinu_sailing_work_flow";

    protected $fillable = [
        "tr_code",
        "receptor",
        "sender",
        "date",
        "time",
        "status"
    ];

    public function work_info(){
        return $this->belongsTo(MelkinuSailingInfoModel::class, "tr_code", "tr_code");
    }
}
