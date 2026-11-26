'use strict';

const prixMin = document.getElementById('prix-min');
const prixMax = document.getElementById('prix-max');
const personnes = document.getElementById('personnes');
const theme = document.getElementById('theme');
const regime = document.getElementById('regime');

const resetButton = document.getElementById('reset-filters');
const menuCount = document.getElementById('menu-count');
const noResult = document.getElementById('no-menu-result');

const menus = document.querySelectorAll('.menu-item');

const filters = [
    prixMin,
    prixMax,
    personnes,
    theme,
    regime
];

// Appliquer les filtres sans recharger la page.
function filterMenus() {

    const minimum = prixMin.value === ''
        ? 0
        : Number(prixMin.value);

    const maximum = prixMax.value === ''
        ? Infinity
        : Number(prixMax.value);

    const nombrePersonnes = personnes.value === ''
        ? Infinity
        : Number(personnes.value);

    let visibleCount = 0;

    menus.forEach(menu => {

        const prix = Number(menu.dataset.prix);

        const minimumPersonnes =
            Number(menu.dataset.personnes);

        const matchPrix =
            prix >= minimum && prix <= maximum;

        const matchTheme =
            theme.value === '' ||
            menu.dataset.theme === theme.value;

        const matchRegime =
            regime.value === '' ||
            menu.dataset.regime === regime.value;

        const matchPersonnes =
            minimumPersonnes <= nombrePersonnes;

        const visible =
            matchPrix &&
            matchTheme &&
            matchRegime &&
            matchPersonnes;

        menu.classList.toggle('d-none', !visible);

        if (visible) {
            visibleCount++;
        }

    });

    menuCount.textContent =
        `${visibleCount} menu(s) disponible(s)`;

    noResult.classList.toggle(
        'd-none',
        visibleCount !== 0 || menus.length === 0
    );
}

// Ecouter les modifications des filtres.
filters.forEach(filter => {
    filter.addEventListener('input', filterMenus);
    filter.addEventListener('change', filterMenus);
});

// Réinitialiser tous les filtres.
resetButton.addEventListener('click', () => {

    filters.forEach(filter => {
        filter.value = '';
    });

    filterMenus();

});

filterMenus();