<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\WorkoutSet $set */
/** @var \App\Models\Workout[] $workouts */
/** @var string|null $error */

$editing = $set->id !== null;
$action = $editing
    ? $link->url('workoutSet.edit', ['id' => $set->id])
    : $link->url('workoutSet.create');
?>

    <h1><?= $editing ? 'Upraviť sériu' : 'Pridať sériu' ?></h1>

<?php if ($error !== null): ?>
    <p role="alert"><?= e($error) ?></p>
<?php endif; ?>

<?php if ($workouts === []): ?>
    <p>Najprv <a href="<?= e($link->url('workout.create')) ?>">pridaj tréning</a>.</p>
<?php else: ?>
    <form method="post" action="<?= e($action) ?>">
        <p>
            <label for="workoutId">Tréning</label>
            <select id="workoutId" name="workoutId" required>
                <option value="">Vyber tréning</option>
                <?php foreach ($workouts as $workout): ?>
                    <option value="<?= e($workout->id) ?>" <?= $set->workoutId === $workout->id ? 'selected' : '' ?>>
                        <?= e($workout->name) ?> (<?= e($workout->trainingDate) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            <label for="exerciseName">Názov cviku</label>
            <input type="text" id="exerciseName" name="exerciseName"
                   value="<?= e($set->exerciseName) ?>" maxlength="120" required>
        </p>
        <p>
            <label for="repetitions">Počet opakovaní</label>
            <input type="number" id="repetitions" name="repetitions"
                   value="<?= e($set->repetitions ?: '') ?>" min="1" max="65535" required>
        </p>
        <p>
            <label for="weightKg">Váha (kg)</label>
            <input type="number" id="weightKg" name="weightKg"
                   value="<?= e($set->weightKg) ?>" min="0" max="9999.99" step="0.01" required>
        </p>
        <button type="submit">Uložiť</button>
        <a href="<?= e($link->url('workoutSet.index')) ?>">Zrušiť</a>
    </form>
<?php endif; ?>