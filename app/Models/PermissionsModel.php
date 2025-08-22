<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class PermissionsModel extends Model
{
    protected $table = "permissions";

    protected $fillable = [
        "permissions_title"
    ];

    public function users()
    {
        return User::whereRaw("FIND_IN_SET(?, permission_id)", [$this->id])->get();
    }

    protected $visible = [
        "id",
        "permission_title"
    ];
}
