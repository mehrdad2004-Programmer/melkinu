<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OfficersPersonalInfoModel;

class OfficersEducationalInfoModel extends Model
{
    protected $table = 'officers_educational_info';

    protected $fillable = [
        'id',
        'collaboration_fields',
        'courses',
        'when_ready',
        'licenses',
        'id_no',
        'work_places',
        'other_jobs',
        'success',
        'now_job',
        'suggested_salary',
        'how_know_us',
        'long_collaboration'
    ];

    public function officers_personal(){
        return $this->belongsTo(OfficersPersonalInfoModel::class, 'id_no', 'id_no');
    }
}
