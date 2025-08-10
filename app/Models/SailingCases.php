<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SailingCasesRequests;


class SailingCases extends Model
{
    protected $table = "sailing_cases";
    protected $fillable = [
        'title',
        "tr_code",
        'meter',
        'city',
        'region',
        'floors',
        'price',
        'trend',
        'date',
        'time',
        'author'
    ];

    public function author()
    {
        return $this->belongsTo(User::class,'username', 'author');
    }

    public function requests()
    {
        return $this->hasMany(SailingCasesRequests::class,'id', 'author');
    }

    public function cases(){
        return $this->belongsTo(SailingCasesRequests::class, "case_no", "id");
    }
}
