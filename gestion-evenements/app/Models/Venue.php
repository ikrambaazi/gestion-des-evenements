<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venue extends Model
{
    // Un lieu peut accueillir plusieurs événements
public function events()
{
    return $this->hasMany(Event::class);
}
}
