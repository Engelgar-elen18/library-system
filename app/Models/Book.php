<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'books';
    
    protected $fillable = [
        'название',
        'автор',
        'жанр',
        'международный_стандартный_книжны',
        'год',
        'экземпляры',
        'издательство',
        'состояние'
    ];

    // Связь с выдачами книг
    public function loans()
    {
        return $this->hasMany(Loan::class, 'книга_id');
    }
}
