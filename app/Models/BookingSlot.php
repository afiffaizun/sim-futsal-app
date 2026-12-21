<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingSlot extends Model
{
    protected $fillable = ['booking_id', 'field_id', 'date', 'hour', 'price'];

    protected $casts = ['date' => 'date'];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function field()
    {
        return $this->belongsTo(Field::class);
    }
}
