<?php

namespace Modules\Library\Models;

use Modules\StudentAdmission\Models\Student;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Library\Database\Factories\LoanFactory;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'student_id',
        'loaned_at',
        'due_at',
        'returned_at',
    ];

    public function casts(): array
    {
        return [
            'loaned_at' => 'datetime',
            'due_at' => 'datetime',
            'returned_at' => 'datetime',
        ];
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
