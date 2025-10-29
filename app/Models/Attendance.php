<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Attendance extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'date',
        'clock_in',
        'clock_out',
        'hours_worked',
        'status',
        'notes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'clock_in' => 'datetime:H:i',
            'clock_out' => 'datetime:H:i',
            'hours_worked' => 'decimal:2',
        ];
    }

    /**
     * User relationship
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Accessor for working_hours (alias for hours_worked)
     */
    public function getWorkingHoursAttribute()
    {
        return $this->hours_worked;
    }

    /**
     * Mutator for working_hours (alias for hours_worked)
     */
    public function setWorkingHoursAttribute($value)
    {
        $this->attributes['hours_worked'] = $value;
    }
}
