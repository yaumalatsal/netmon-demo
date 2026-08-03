<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subscription extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'renewal_date' => 'date',
        ];
    }

    public function credentials()
    {
        return $this->morphMany(Credential::class, 'credentialable');
    }
}
