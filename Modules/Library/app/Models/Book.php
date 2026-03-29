<?php

namespace Modules\Library\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Library\Database\Factories\BookFactory;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'author',
        'isbn',
        'published_year',
        'available_copies',
        'total_copies',
        'description',
    ];

    public function casts(): array
    {
        return [
            'published_year' => 'integer',
            'available_copies' => 'integer',
            'total_copies' => 'integer',
        ];
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
