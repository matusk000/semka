<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\WorkoutSet[] $sets */
/** @var array<int, string> $workoutNames */
?>
    <h1>Série cvikov</h1>
    <p><a href="<?= e($link->url('workoutSet.create')) ?>">Pridať sériu</a></p>

<?php if ($sets === []): ?>
    <p>Zatiaľ nemáš žiadne série.</p>
<?php else: ?>
    <ul>
        <?php foreach ($sets as $set): ?>

            <li>
                <strong><?= e($set->exerciseName) ?></strong>
                (<?= e($set->repetitions) ?> opakovaní, <?= e($set->weightKg) ?> kg)
                – tréning <?= e($workoutNames[$set->workoutId]) ?>
                <a href="<?= e($link->url('workoutSet.edit', ['id' => $set->id])) ?>">Upraviť</a>
                <form method="post" action="<?= e($link->url('workoutSet.delete', ['id' => $set->id])) ?>">
                    <button type="submit">Odstrániť</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>