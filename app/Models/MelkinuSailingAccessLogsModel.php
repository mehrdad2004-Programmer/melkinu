<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\MelkinuSailingInfoModel;
class MelkinuSailingAccessLogsModel extends Model
{
    protected $table = "tr_code";
    
    protected $fillable = [
        "tr_code",
        "date",
        "time",
        "username",
        "type",
        "form_no",
    ];

    public function access_info(){
        return $this->belongsTo(MelkinuSailingInfoModel::class, "tr_code", "tr_code");
    }
}
