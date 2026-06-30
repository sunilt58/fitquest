// Language switcher
function toggleLang() {
    const dropdown = document.getElementById('langDropdown');
    const trigger  = document.getElementById('langTrigger');
    if (!dropdown) return;
    const isOpen = dropdown.classList.toggle('open');
    trigger.classList.toggle('open', isOpen);
}

document.addEventListener('click', function(e) {
    if (!e.target.closest('.lang-wrap')) {
        const dropdown = document.getElementById('langDropdown');
        const trigger  = document.getElementById('langTrigger');
        if (dropdown) dropdown.classList.remove('open');
        if (trigger)  trigger.classList.remove('open');
    }
});

// Exercise input + category picker
document.addEventListener('DOMContentLoaded', function () {
    const categoryData = window.categoryData || {};

    const input        = document.getElementById('exerciseInput');
    const arrowBtn      = document.getElementById('epArrowBtn');
    const panel         = document.getElementById('epPanel');
    const stepCategory  = document.getElementById('stepCategory');
    const stepExercise  = document.getElementById('stepExercise');
    const exerciseList  = document.getElementById('exerciseList');
    const catLabel      = document.getElementById('catLabel');
    const backBtn       = document.getElementById('backBtn');
    const suggestBox    = document.getElementById('epSuggestBox');

    if (!input) return;

    function getAllExerciseNames() {
        const all = [];
        Object.values(categoryData).forEach(items => {
            items.forEach(name => all.push(name));
        });
        return all;
    }

    // Typing in the input shows live suggestions
    input.addEventListener('input', () => {
        const query = input.value.trim();
        suggestBox.innerHTML = '';
        panel.classList.remove('open');

        if (!query) {
            suggestBox.classList.remove('open');
            return;
        }

        const matches = getAllExerciseNames().filter(name =>
            name.toLowerCase().includes(query.toLowerCase())
        ).slice(0, 6);

        if (matches.length === 0) {
            suggestBox.classList.remove('open');
            return;
        }

        matches.forEach(name => {
            const item = document.createElement('div');
            item.className = 'ep-suggest-item';
            item.textContent = name;
            item.addEventListener('click', () => {
                input.value = name;
                suggestBox.classList.remove('open');
            });
            suggestBox.appendChild(item);
        });

        suggestBox.classList.add('open');
    });

    // Arrow button opens the category panel
    arrowBtn.addEventListener('click', () => {
        suggestBox.classList.remove('open');
        panel.classList.toggle('open');
        stepCategory.style.display = 'block';
        stepExercise.style.display = 'none';
    });

    // Selecting a category shows its exercise list
    document.querySelectorAll('.ep-cat-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const cat = btn.dataset.cat;
            catLabel.textContent = cat;
            exerciseList.innerHTML = '';

            const items = categoryData[cat] || [];
            items.forEach(name => {
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'ep-item-btn';
                b.textContent = name;
                b.addEventListener('click', () => {
                    input.value = name;
                    panel.classList.remove('open');
                });
                exerciseList.appendChild(b);
            });

            stepCategory.style.display = 'none';
            stepExercise.style.display = 'block';
        });
    });

    backBtn.addEventListener('click', () => {
        stepExercise.style.display = 'none';
        stepCategory.style.display = 'block';
    });

    // Close panel/suggestions when clicking outside
    document.addEventListener('click', function (e) {
        if (!input.contains(e.target) && !suggestBox.contains(e.target)) {
            suggestBox.classList.remove('open');
        }
        if (!arrowBtn.contains(e.target) && !panel.contains(e.target)) {
            panel.classList.remove('open');
        }
    });
});