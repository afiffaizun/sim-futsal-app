<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SlotBlock extends Model
{
    protected $fillable = ['field_id', 'date', 'hour', 'reason', 'created_by'];

    protected $casts = [
        'date' => 'date',
    ];

    public function field()
    {
        return $this->belongsTo(Field::class);
    }
}
