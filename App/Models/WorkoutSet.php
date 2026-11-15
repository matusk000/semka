<?php

namespace App\Models;

use Framework\Core\Model;

class WorkoutSet extends Model
{
    public ?int $id = null;
    public int $workoutId = 0;
    public string $exerciseName = '';
    public int $repetitions = 0;
    public string $weightKg = '0.00';

    protected static function getTableName(): string
    {
        return 'workout_sets';
    }
}