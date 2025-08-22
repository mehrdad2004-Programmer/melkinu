<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RolesModel extends Model
{
    protected $table = "roles";

    protected $fillable = [
        "role_title"
    ];

    public function users()
    {
        return User::whereRaw("FIND_IN_SET(?, role_id)", [$this->id])->get();
    }

    protected $visible = [
        "id",
        "role_title"
    ];
}
