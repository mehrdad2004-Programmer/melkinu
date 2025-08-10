<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use App\Models\SailingCases;


class SailingCasesRequests extends Model
{
    protected $table = "sailing_cases_requests";
    protected $fillable = [
        'username',
        'case_no',
        'date',
        'time'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'username', 'username');
    }

    public function requests()
    {
        return $this->belongsTo(SailingCases::class, 'id', 'case_no');
    }

    public function work_flow()
    {
        return $this->hasMany(SailingCasesWorkFlow::class, 'tr_code', 'case_no');
    }

    public function cases(){
        return $this->hasMany(SailingCases::class, "id", "case_no");
    }
}
