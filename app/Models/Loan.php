<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $table = 'loans';
    
    protected $fillable = [
        'книга_id',
        'читатель_id',
        'дата_выдачи',
        'плановый_срок_возврата',
        'фактическая_дата_возврата',
        'просрочка'
    ];

    public function book()
    {
        return $this->belongsTo(Book::class, 'книга_id');
    }

    public function reader()
    {
        return $this->belongsTo(Reader::class, 'читатель_id');
    }
public function librarian()
{
    return $this->belongsTo(Librarian::class, 'librarian_id');
}
}
