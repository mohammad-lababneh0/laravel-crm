<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Client extends Model
{
    use SoftDeletes;
    protected $fillable = ['company', 'vat', 'address'];
    public function projects()
    {
        return $this->hasMany(Project::class);

    }
    protected static function booted()
    {
        static::deleting(function ($client) {
            $client->projects()->delete();
        });
}
}