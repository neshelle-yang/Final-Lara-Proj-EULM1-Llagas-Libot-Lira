<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    protected $primaryKey = 'member_id';

    protected $fillable = [
        'student_no', 'fullname', 'course', 'year_level',
        'contact_number', 'email', 'address', 'status',
    ];

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class, 'member_id', 'member_id');
    }
}
