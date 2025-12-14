<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'is_completed',
        'due_date',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'due_date' => 'date',
    ];

    /**
     * Todo belongs to user
     */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope: hanya todo yang belum selesai
     */
    public function scopePending($query)
    {
        return $query->where('is_completed', false);
    }

    /**
     * Scope: hanya todo yang selesai
     */
    public function scopeCompleted($query)
    {
        return $query->where('is_completed', true);
    }

    // /**
    //  * Scope: hanya todo yang tidak memiliki due date
    //  */
    // public function scopeWithoutDueDate($query)
    // {
    //     return $query->whereNull('due_date');
    // }

    // /**
    //  * Scope: hanya todo yang memiliki due date
    //  */
    // public function scopeWithDueDate($query)
    // {
    //     return $query->whereNotNull('due_date');
    // }

}
