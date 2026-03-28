<?php

namespace Modules\StudentAdmission\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'status',
        'score',
        'notes',
    ];

    public function casts(): array
    {
        return [
            'score' => 'decimal:2',
        ];
    }

    public function student()
    {
        return $this->hasOne(Student::class);
    }
}
