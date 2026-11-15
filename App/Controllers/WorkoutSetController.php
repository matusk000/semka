<?php

namespace App\Controllers;

use App\Models\Workout;
use App\Models\WorkoutSet;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class WorkoutSetController extends BaseController
{
    public function index(Request $request): Response
    {
        $workoutNames = [];

        foreach (Workout::getAll() as $workout) {
            $workoutNames[$workout->id] = $workout->name;
        }

        return $this->html([
            'sets' => WorkoutSet::getAll(),
            'workoutNames' => $workoutNames,
        ]);
    }
    public function create(Request $request): Response
    {
        return $this->handleForm($request, new WorkoutSet());
    }

    public function edit(Request $request): Response
    {
        $id = filter_var($request->get('id'), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);

        $set = $id === false ? null : WorkoutSet::getOne($id);

        if ($set === null) {
            return $this->redirect($this->url('workoutSet.index'));
        }

        return $this->handleForm($request, $set);
    }

    public function delete(Request $request): Response
    {
        if ($request->isPost()) {
            $id = filter_var($request->get('id'), FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1],
            ]);

            if ($id !== false) {
                $set = WorkoutSet::getOne($id);
                $set?->delete();
            }
        }

        return $this->redirect($this->url('workoutSet.index'));
    }
    private function handleForm(Request $request, WorkoutSet $set): Response
    {
        $error = null;

        if ($request->isPost()) {
            $workoutId = filter_var($request->post('workoutId'), FILTER_VALIDATE_INT);
            $repetitions = filter_var($request->post('repetitions'), FILTER_VALIDATE_INT);

            $set->workoutId = $workoutId === false ? 0 : $workoutId;
            $set->exerciseName = trim((string) $request->post('exerciseName'));
            $set->repetitions = $repetitions === false ? 0 : $repetitions;
            $set->weightKg = trim((string) $request->post('weightKg'));

            if (
                $set->workoutId > 0
                && Workout::getOne($set->workoutId) !== null
                && preg_match('/^.{1,120}$/usD', $set->exerciseName)
                && $set->repetitions >= 1
                && $set->repetitions <= 65535
                && preg_match('/^\d{1,4}(?:\.\d{1,2})?$/D', $set->weightKg)
            ) {
                $set->save();

                return $this->redirect($this->url('workoutSet.index'));
            }

            $error = 'Vyber existujúci tréning a skontroluj názov cviku, opakovania a váhu.';
        }

        return $this->html([
            'set' => $set,
            'workouts' => Workout::getAll(),
            'error' => $error,
        ], 'form');
    }
}