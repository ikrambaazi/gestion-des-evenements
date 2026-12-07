<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
 // Un événement appartient à un lieu
public function venue()
{
    return $this->belongsTo(Venue::class);
}

// Un événement appartient à un organisateur
public function organizer()
{
    return $this->belongsTo(User::class, 'organizer_id');
}

// Un événement possède plusieurs inscriptions
public function registrations()
{
    return $this->hasMany(Registration::class);
}
}
