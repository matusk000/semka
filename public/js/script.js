class WorkoutSetFilter {
    constructor() {
        this.list = document.getElementById('workout-set-list');
        this.search = document.getElementById('set-search');
        this.workout = document.getElementById('set-workout');
        this.sort = document.getElementById('set-sort');
        this.count = document.getElementById('set-count');
        this.reps = document.getElementById('set-repetitions');
        this.volume = document.getElementById('set-volume');
        this.empty = document.getElementById('set-empty');
        this.items = Array.from(this.list.querySelectorAll('li'));

        this.search.addEventListener('input', () => this.update());
        this.workout.addEventListener('change', () => this.update());
        this.sort.addEventListener('change', () => this.update());
        document.getElementById('set-reset').addEventListener('click', () => this.reset());

        this.update();
    }

    update() {
        const text = this.search.value.toLowerCase().trim();
        const selectedWorkout = this.workout.value;
        const visible = [];

        this.items.forEach((item) => {
            const name = item.dataset.exercise.toLowerCase();
            const workoutId = item.dataset.workout;
            const matchesName = name.includes(text);
            const matchesWorkout = selectedWorkout === '' || workoutId === selectedWorkout;

            if (matchesName && matchesWorkout) {
                item.hidden = false;
                visible.push(item);
            } else {
                item.hidden = true;
            }
        });

        this.sortItems(visible);
        this.showStatistics(visible);
        this.empty.hidden = visible.length > 0;
    }

    sortItems(items) {
        const choice = this.sort.value;

        items.sort((a, b) => {
            const weightA = Number(a.dataset.weight);
            const weightB = Number(b.dataset.weight);
            const repsA = Number(a.dataset.repetitions);
            const repsB = Number(b.dataset.repetitions);

            if (choice === 'weight') return weightB - weightA;
            if (choice === 'reps') return repsB - repsA;
            if (choice === 'volume') return weightB * repsB - weightA * repsA;
            if (choice === 'name') {
                return a.dataset.exercise.localeCompare(b.dataset.exercise, 'sk');
            }
            return Number(a.dataset.order) - Number(b.dataset.order);
        });

        items.forEach((item) => this.list.appendChild(item));
    }

    showStatistics(items) {
        let totalReps = 0;
        let totalVolume = 0;

        items.forEach((item) => {
            const reps = Number(item.dataset.repetitions);
            const weight = Number(item.dataset.weight);
            totalReps += reps;
            totalVolume += reps * weight;
        });

        this.count.textContent = items.length;
        this.reps.textContent = totalReps;
        this.volume.textContent = totalVolume.toFixed(2) + ' kg';
    }

    reset() {
        this.search.value = '';
        this.workout.value = '';
        this.sort.value = 'default';
        this.update();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('workout-set-list')) {
        new WorkoutSetFilter();
    }
});
