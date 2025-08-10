<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OfficersPersonalInfoModel;

class OfficersRegAccessLogsInfoModel extends Model
{
    protected $table = 'officers_reg_access_logs';

    protected $fillable = [
        'id',
        'expert',
        'date',
        'time',
        'id_no',
        "type"
    ];

    public function officer_personal(){
        return $this->belongsTo(OfficersPersonalInfoModel::class, 'id_no', 'id_no');
    }
}
