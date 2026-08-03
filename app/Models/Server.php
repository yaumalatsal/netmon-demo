<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Server extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    public function credentials()
    {
        return $this->morphMany(Credential::class, 'credentialable');
    }
}
