<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use SoftDeletes;

    protected $fillable = ['client_id', 'title', 'description'];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}