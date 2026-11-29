class WorkoutSetBrowser {
    constructor(container) {
        this.container = container;
        this.list = container.querySelector('#workout-set-list');
        this.items = [...this.list.querySelectorAll('.workout-set-item')];
        this.search = container.querySelector('#set-search');
        this.workout = container.querySelector('#set-workout');
        this.sort = container.querySelector('#set-sort');
        this.count = container.querySelector('#set-count');
        this.volume = container.querySelector('#set-volume');
        this.totalReps = container.querySelector('#set-repetitions');
        this.empty = container.querySelector('#set-empty');
        this.reset = container.querySelector('#set-reset');
        this.bindEvents();
        this.update();
    }

    bindEvents() {
        this.search.addEventListener('input', () => this.update());
        this.workout.addEventListener('change', () => this.update());
        this.sort.addEventListener('change', () => this.update());
        this.reset.addEventListener('click', () => this.resetFilters());
    }

    normalize(value) {
        return value.trim().normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '').toLocaleLowerCase('sk');
    }

    readItem(item) {
        return {
            element: item,
            name: item.dataset.exercise || '',
            workout: item.dataset.workout || '',
            repetitions: Number(item.dataset.repetitions) || 0,
            weight: Number(item.dataset.weight) || 0
        };
    }

    matchesFilters(set) {
        const query = this.normalize(this.search.value);
        const nameMatches = this.normalize(set.name).includes(query);
        const workoutMatches = !this.workout.value ||
            set.workout === this.workout.value;
        return nameMatches && workoutMatches;
    }

    compareSets(first, second) {
        switch (this.sort.value) {
            case 'weight-desc':
                return second.weight - first.weight;
            case 'weight-asc':
                return first.weight - second.weight;
            case 'reps-desc':
                return second.repetitions - first.repetitions;
            case 'volume-desc':
                return second.weight * second.repetitions -
                    first.weight * first.repetitions;
            case 'name':
                return first.name.localeCompare(second.name, 'sk');
            default:
                return 0;
        }
    }

    formatNumber(number) {
        return new Intl.NumberFormat('sk-SK', {
            maximumFractionDigits: 2
        }).format(number);
    }

    update() {
        const sets = this.items.map(item => this.readItem(item));
        const visibleSets = sets.filter(set => this.matchesFilters(set));
        visibleSets.sort((a, b) => this.compareSets(a, b));

        const visibleElements = new Set(visibleSets.map(set => set.element));
        for (const set of sets) {
            set.element.hidden = !visibleElements.has(set.element);
        }
        for (const set of visibleSets) {
            this.list.appendChild(set.element);
        }

        const volume = visibleSets.reduce(
            (sum, set) => sum + set.weight * set.repetitions, 0
        );
        const repetitions = visibleSets.reduce(
            (sum, set) => sum + set.repetitions, 0
        );

        this.count.textContent = String(visibleSets.length);
        this.volume.textContent = this.formatNumber(volume) + ' kg';
        this.totalReps.textContent = this.formatNumber(repetitions);
        this.empty.hidden = visibleSets.length !== 0;
    }

    resetFilters() {
        this.search.value = '';
        this.workout.value = '';
        this.sort.value = 'default';
        this.update();
        this.search.focus();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const container = document.querySelector('#workout-set-browser');
    if (container) {
        new WorkoutSetBrowser(container);
    }
});
