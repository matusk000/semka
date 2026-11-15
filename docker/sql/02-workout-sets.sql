CREATE TABLE IF NOT EXISTS workout_sets (
                                            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                                            workoutId INT UNSIGNED NOT NULL,
                                            exerciseName VARCHAR(120) NOT NULL,
    repetitions SMALLINT UNSIGNED NOT NULL,
    weightKg DECIMAL(6, 2) UNSIGNED NOT NULL,
    CONSTRAINT fk_workout_sets_workout
    FOREIGN KEY (workoutId) REFERENCES workouts(id)
    ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;