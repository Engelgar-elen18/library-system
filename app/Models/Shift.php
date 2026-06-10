<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    protected $table = 'shifts';
    
    protected $fillable = [
        'librarian_id',
        'дата',
        'начало',
        'конец',
        'обслужено_читателей',
        'выдано_книг',
        'принято_книг'
    ];

    public function librarian()
    {
        return $this->belongsTo(Librarian::class);
    }
}

