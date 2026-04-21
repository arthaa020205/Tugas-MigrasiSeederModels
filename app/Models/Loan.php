<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'book_id',
        'is_return'
    ];

    protected static function newFactory()
    {
        return \Database\Factories\LoanDetailFactory::new();
    }

    // 🔗 ke Loan
    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    // 🔗 ke Book
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}