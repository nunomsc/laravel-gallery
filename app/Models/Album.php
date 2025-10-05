<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
        public function media()
    {
        return $this->hasMany(Media::class);
    }

}
