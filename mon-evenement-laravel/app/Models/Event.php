<?php
namespace App\\Models;
use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;
class Event extends Model
{
    protected $fillable = ['title','description','category_id','event_date','start_time','end_time','venue','capacity','organizer_name'];
    protected function casts(): array { return ['event_date' => 'date']; }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
}