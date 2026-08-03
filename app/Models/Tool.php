<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tool extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'license_key' => 'encrypted',
        ];
    }

    public function credentials()
    {
        return $this->morphMany(Credential::class, 'credentialable');
    }
}
