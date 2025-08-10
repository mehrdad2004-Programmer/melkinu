<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MelkinuShoppingInfoModel extends Model
{
    protected $table = "melkinu_shopping_info";

    protected $fillable = [
        "username",
        "shop_type",
        "shop_price",
        "land_type",
        "province",
        "city",
        "region",
        "tr_code"
    ];

    public function shopping_tech(){
        return $this->hasOne(MelkinuShoppingTechInfoModel::class, "tr_code", "tr_code");
    }

    public function shopping_details(){
        return $this->hasOne(MelkinuShoppingDetailsModel::class, "tr_code", "tr_code");
    }

    public function shopping_docs(){
        return $this->hasOne(MelkinuShoppingDocsModel::class, "tr_code", 'tr_code');
    }

    public function shopping_refer(){
        return $this->hasOne(MelkinuReferLogsShoppingModel::class, "tr_code", "tr_code");
    }

    public function shopping_access(){
        return $this->hasOne(MelkinuAccessLogsShoppingModel::class, "tr_code", "tr_code");
    }
}
