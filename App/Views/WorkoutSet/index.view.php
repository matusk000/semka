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
    <div>
        <label for="set-search">Vyhľadať cvik:</label>
        <input type="search" id="set-search" placeholder="Názov cviku">

        <label for="set-workout">Tréning:</label>
        <select id="set-workout">
            <option value="">Všetky tréningy</option>
            <?php foreach ($workoutNames as $id => $name): ?>
                <option value="<?= e($id) ?>"><?= e($name) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="set-sort">Zoradiť podľa:</label>
        <select id="set-sort">
            <option value="default">Pôvodné poradie</option>
            <option value="name">Názov cviku</option>
            <option value="weight">Najväčšia váha</option>
            <option value="reps">Najviac opakovaní</option>
            <option value="volume">Najväčší objem série</option>
        </select>
        <button id="set-reset" type="button">Zrušiť filtre</button>
    </div>

    <p aria-live="polite">
        Počet sérií: <strong id="set-count"><?= count($sets) ?></strong>,
        opakovania spolu: <strong id="set-repetitions">–</strong>,
        celkový objem: <strong id="set-volume">–</strong>
    </p>
    <p id="set-empty" hidden>Žiadne série nevyhovujú filtrom.</p>

    <ul id="workout-set-list">
        <?php foreach ($sets as $index => $set): ?>
            <li data-order="<?= $index ?>"
                data-exercise="<?= e($set->exerciseName) ?>"
                data-workout="<?= e($set->workoutId) ?>"
                data-repetitions="<?= e($set->repetitions) ?>"
                data-weight="<?= e($set->weightKg) ?>">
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
