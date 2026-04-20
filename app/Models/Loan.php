<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'member_name',
        'user_id',
        'loan_date',
        'return_date',
        'due_date',
        'fine',
        'status',
    ];

    protected $casts = [
        'loan_date' => 'date',
        'return_date' => 'date',
        'due_date' => 'date',
    ];

    /*
    |--------------------------------------
    | RELATIONS
    |--------------------------------------
    */

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------
    | STATUS CHECK
    |--------------------------------------
    */

    public function isActive()
    {
        return $this->status === 'borrowed';
    }

    public function isReturned()
    {
        return $this->status === 'returned';
    }

    public function isOverdue()
    {
        if ($this->isActive() && $this->due_date) {
            return Carbon::now()->greaterThan($this->due_date);
        }

        return false;
    }

    /*
    |--------------------------------------
    | FINE SYSTEM (DENDA)
    |--------------------------------------
    */

    public function calculateFine()
    {
        if (!$this->return_date || !$this->due_date) {
            return 0;
        }

        $returnDate = $this->return_date;
        $dueDate = $this->due_date;

        if ($returnDate->greaterThan($dueDate)) {
            $lateDays = $dueDate->diffInDays($returnDate); // FIXED
            return $lateDays * 1000; // Rp 1.000 / hari
        }

        return 0;
    }

    /**
     * Auto update fine ke database
     */
    public function updateFine()
    {
        $this->fine = $this->calculateFine();
        $this->save();

        return $this->fine;
    }
}