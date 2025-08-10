<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OfficersPersonalInfoModel;

class OfficersDocsInfoModel extends Model
{
    protected $table = 'officers_docs_info';

    protected $fillable = [
        'id',
        'front_card',
        'back_card',
        'persian_pic',
        'id_no'
    ];

    public function officers_personal(){
        return $this->belongsTo(OfficersPersonalInfoModel::class, 'id_no', 'id_no');
    }
}

