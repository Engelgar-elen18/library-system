<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Librarian extends Model
{
    protected $table = 'librarians';
    
    protected $fillable = [
        'user_id',
        'должность',
        'телефон',
        'смена_начало',
        'смена_конец',
        'день_недели'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function shifts()
    {
        return $this->hasMany(Shift::class);
    }
}
