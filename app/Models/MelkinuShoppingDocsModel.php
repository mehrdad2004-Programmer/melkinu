<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MelkinuShoppingDocsModel extends Model
{
    protected $table = "melkinu_shopping_docs";

    protected $fillable = [
        "title",
        "place_exp",
        "id_no",
        "tr_code",
    ];

    public function shopping_docs(){
        return $this->belongsTo(MelkinuShoppingInfoModel::class, "tr_code", "tr_code");
    }
}
