<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OfficersDocsInfoModel;
use App\Models\OfficersEducationalInfoModel;
use App\Models\OfficersRegAccessLogsInfoModel;

class OfficersPersonalInfoModel extends Model
{
    protected $table = 'officers_personal_info';

    protected $fillable = [
        'fname',
        'lname',
        'id_no',
        'shenasname_no',
        'exp_place',
        'birth_date',
        'phone_no',
        'sm_no',
        'living_type',
        'telephone_no',
        'zip_code',
        'friend_no',
        'married_status',
        'car_type',
        "status"
    ];

    public function officers_docs(){
        return $this->hasOne(OfficersDocsInfoModel::class, 'id_no', 'id_no');
    }

    public function officers_educational(){
        return $this->hasOne(OfficersEducationalInfoModel::class, 'id_no', 'id_no');
    }

    public function officers_logs(){
        return $this->hasMany(OfficersRegAccessLogsInfoModel::class, 'id_no', 'id_no');
    }
}
