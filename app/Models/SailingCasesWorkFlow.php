<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SailingCasesRequest;

class SailingCasesWorkFlow extends Model
{
    protected $table = "sailing_cases_work_flows";
    protected $fillable = [
        'tr_code',
        'status',
        'officer',
        'date',
        'time'
    ];

    public function requests()
    {
        return $this->belongsTo(SailingCasesRequests::class,'id', 'tr_code');
    }

    public function officer()
    {
        return $this->belongsTo(User::class,'username', 'officer');
    }

    public function work_flow(){
        return $this->belongsTo(SailingCasesRequests::class, "case_no", "tr_code");
    }
}

