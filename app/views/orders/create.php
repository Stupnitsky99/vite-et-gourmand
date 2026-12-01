<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function escapeOrderForm(mixed $value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

$menuId = (int) $menu['id'];
$minimum = (int) $menu['nombre_personnes_min'];
$prixBase = (string) $menu['prix'];

if ($minimum <= 0) {
    throw new RuntimeException('Menu invalide.');
}

$prixAffiche = number_format(
    (float) $prixBase,
    2,
    ',',
    ' '
);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title><?= escapeOrderForm($pageTitle) ?></title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <a
                href="/menus/<?= $menuId ?>"
                class="btn btn-outline-secondary mb-4"
            >
                Retour au menu
            </a>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <h1 class="h3 mb-3">
                        Commander un menu
                    </h1>

                    <h2 class="h5">
                        <?= escapeOrderForm($menu['titre']) ?>
                    </h2>

                    <p class="text-muted">
                        Prix pour <?= $minimum ?> personnes :
                        <strong><?= $prixAffiche ?> €</strong>
                    </p>

                    <?php if (!empty($menu['conditions'])): ?>
                        <div class="alert alert-warning">
                            <strong>Conditions du menu :</strong>
                            <p class="mb-0">
                                <?= nl2br(
                                    escapeOrderForm($menu['conditions'])
                                ) ?>
                            </p>
                        </div>
                    <?php endif; ?>

                    <form
                        id="commande-form"
                        action="/commandes"
                        method="POST"
                    >
                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= escapeOrderForm(
                                $_SESSION['csrf_token']
                            ) ?>"
                        >

                        <input
                            type="hidden"
                            name="menu_id"
                            value="<?= $menuId ?>"
                        >

                        <!-- Montant du devis accepte -->
                        <input
                            type="hidden"
                            id="prix_accepte_centimes"
                            name="prix_accepte_centimes"
                            value=""
                        >

                        <div class="mb-3">
                            <label
                                for="nombre_personnes"
                                class="form-label"
                            >
                                Nombre de personnes
                            </label>

                            <input
                                type="number"
                                class="form-control"
                                id="nombre_personnes"
                                name="nombre_personnes"
                                min="<?= $minimum ?>"
                                value="<?= $minimum ?>"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label
                                for="date_prestation"
                                class="form-label"
                            >
                                Date de prestation
                            </label>

                            <input
                                type="date"
                                class="form-control"
                                id="date_prestation"
                                name="date_prestation"
                                min="<?= date('Y-m-d') ?>"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label
                                for="heure_livraison"
                                class="form-label"
                            >
                                Heure de livraison
                            </label>

                            <input
                                type="time"
                                class="form-control"
                                id="heure_livraison"
                                name="heure_livraison"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label
                                for="adresse_livraison"
                                class="form-label"
                            >
                                Adresse de livraison
                            </label>

                            <textarea
                                class="form-control"
                                id="adresse_livraison"
                                name="adresse_livraison"
                                rows="3"
                                maxlength="1000"
                                placeholder="Numéro et nom de rue"
                                required
                            ></textarea>
                        </div>

                        <div class="mb-3">
                            <label
                                for="ville_livraison"
                                class="form-label"
                            >
                                Ville de livraison
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="ville_livraison"
                                name="ville_livraison"
                                placeholder="Exemple : Bordeaux"
                                maxlength="100"
                                autocomplete="address-level2"
                                required
                            >

                            <div class="form-text">
                                Livraison gratuite à Bordeaux.
                                Hors Bordeaux : 5,00 € +
                                0,59 € par kilomètre routier.
                            </div>
                        </div>

                        <div class="d-flex align-items-center
                                    flex-wrap gap-3 mb-4">

                            <button
                                type="button"
                                id="calculer-devis"
                                class="btn btn-outline-primary"
                            >
                                Calculer mon devis
                            </button>

                            <span
                                id="devis-statut"
                                class="small text-muted"
                                role="status"
                                aria-live="polite"
                            >
                                Renseignez votre adresse pour
                                calculer le devis.
                            </span>
                        </div>

                        <div class="card bg-light mb-4">
                            <div class="card-body">

                                <h3 class="h5 mb-3">
                                    Récapitulatif du prix
                                </h3>

                                <div class="d-flex
                                            justify-content-between mb-2">
                                    <span>Prix du menu</span>
                                    <strong id="prix-menu">
                                        <?= $prixAffiche ?> €
                                    </strong>
                                </div>

                                <div class="d-flex
                                            justify-content-between mb-2">
                                    <span>Réduction</span>
                                    <span id="reduction">
                                        0,00 €
                                    </span>
                                </div>

                                <div class="d-flex
                                            justify-content-between mb-2">
                                    <span>Distance routière</span>
                                    <span id="distance">
                                        À calculer
                                    </span>
                                </div>

                                <div class="d-flex
                                            justify-content-between mb-2">
                                    <span>Livraison</span>
                                    <span id="frais-livraison">
                                        À calculer
                                    </span>
                                </div>

                                <hr>

                                <div class="d-flex
                                            justify-content-between">
                                    <strong>Total à payer</strong>
                                    <strong id="prix-total">
                                        À calculer
                                    </strong>
                                </div>

                                <p class="small text-muted mt-3 mb-0">
                                    Une réduction de 10 % est
                                    appliquée à partir de
                                    <?= $minimum + 5 ?> personnes.
                                    Le total est vérifié côté serveur
                                    lors de l'enregistrement.
                                </p>
                            </div>
                        </div>

                        <div
                            id="devis-erreur"
                            class="alert alert-danger d-none"
                            role="alert"
                        ></div>

                        <button
                            type="submit"
                            id="valider-commande"
                            class="btn btn-success w-100"
                            disabled
                        >
                            Valider ma commande
                        </button>

                    </form>

                </div>
            </div>
        </div>
    </div>
</main>

<script>
'use strict';

const minimum = <?= json_encode($minimum) ?>;
const prixBase = <?= json_encode($prixBase) ?>;

const form = document.getElementById('commande-form');
const personnesInput = document.getElementById('nombre_personnes');
const dateInput = document.getElementById('date_prestation');
const heureInput = document.getElementById('heure_livraison');
const adresseInput = document.getElementById('adresse_livraison');
const villeInput = document.getElementById('ville_livraison');

const prixAccepteInput =
    document.getElementById('prix_accepte_centimes');

const prixMenuElement = document.getElementById('prix-menu');
const reductionElement = document.getElementById('reduction');
const distanceElement = document.getElementById('distance');
const livraisonElement = document.getElementById('frais-livraison');
const totalElement = document.getElementById('prix-total');

const statutElement = document.getElementById('devis-statut');
const erreurElement = document.getElementById('devis-erreur');
const calculerButton = document.getElementById('calculer-devis');
const validerButton = document.getElementById('valider-commande');

const prixBaseCentimes = Number(prixBase.replace('.', ''));

let devisValide = false;
let devisEnCours = false;
let versionChamps = 0;

function formatPrix(centimes) {
    return (centimes / 100).toLocaleString('fr-FR', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }) + ' €';
}

function afficherErreur(message) {
    erreurElement.textContent = message;
    erreurElement.classList.remove('d-none');
}

function masquerErreur() {
    erreurElement.textContent = '';
    erreurElement.classList.add('d-none');
}

function invaliderDevis() {
    versionChamps++;
    devisValide = false;
    prixAccepteInput.value = '';
    validerButton.disabled = true;

    distanceElement.textContent = 'À calculer';
    livraisonElement.textContent = 'À calculer';
    totalElement.textContent = 'À calculer';

    statutElement.textContent = 'Devis à calculer.';
    masquerErreur();
}

function afficherPrixIndicatif() {
    const personnes = Number(personnesInput.value);

    if (
        !Number.isSafeInteger(personnes) ||
        personnes < minimum ||
        !Number.isSafeInteger(prixBaseCentimes)
    ) {
        prixMenuElement.textContent = '—';
        reductionElement.textContent = '—';
        return;
    }

    const prixCentimes = Math.floor(
        (prixBaseCentimes * personnes +
            Math.floor(minimum / 2)) / minimum
    );

    const reductionCentimes = personnes >= minimum + 5
        ? Math.floor((prixCentimes * 10 + 50) / 100)
        : 0;

    prixMenuElement.textContent = formatPrix(prixCentimes);
    reductionElement.textContent =
        '- ' + formatPrix(reductionCentimes);
}

async function calculerDevis() {
    if (devisEnCours) {
        return;
    }

    invaliderDevis();

    const personnes = Number(personnesInput.value);

    if (
        !Number.isSafeInteger(personnes) ||
        personnes < minimum
    ) {
        afficherErreur('Nombre de personnes invalide.');
        return;
    }

    if (
        adresseInput.value.trim() === '' ||
        villeInput.value.trim() === ''
    ) {
        afficherErreur(
            'Veuillez renseigner votre adresse et votre ville.'
        );
        return;
    }

    if (!form.reportValidity()) {
        return;
    }

    const versionRequete = versionChamps;

    devisEnCours = true;
    calculerButton.disabled = true;
    calculerButton.textContent = 'Calcul en cours...';
    statutElement.textContent = 'Calcul du devis en cours...';

    try {
        const donnees = new FormData(form);

        const response = await fetch('/api/livraison/devis', {
            method: 'POST',
            body: donnees,
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json'
            }
        });

        const resultat = await response.json();

        if (versionRequete !== versionChamps) {
            return;
        }

        if (!response.ok) {
            throw new Error(
                resultat.error || 'Impossible de calculer le devis.'
            );
        }

        const champsMontants = [
            'prix_menu_centimes',
            'reduction_centimes',
            'frais_livraison_centimes',
            'prix_total_centimes'
        ];

        if (!champsMontants.every(
            champ => Number.isSafeInteger(resultat[champ]) &&
                     resultat[champ] >= 0
        )) {
            throw new Error('Réponse tarifaire invalide.');
        }

        const distance = Number(resultat.distance_km);

        if (!Number.isFinite(distance) || distance < 0) {
            throw new Error('Distance de livraison invalide.');
        }

        prixMenuElement.textContent =
            formatPrix(resultat.prix_menu_centimes);

        reductionElement.textContent =
            '- ' + formatPrix(resultat.reduction_centimes);

        distanceElement.textContent =
            distance.toLocaleString('fr-FR', {
                maximumFractionDigits: 2
            }) + ' km';

        livraisonElement.textContent =
            formatPrix(resultat.frais_livraison_centimes);

        totalElement.textContent =
            formatPrix(resultat.prix_total_centimes);

        // Conserver le montant effectivement affiche.
        prixAccepteInput.value =
            String(resultat.prix_total_centimes);

        devisValide = true;
        validerButton.disabled = false;

        statutElement.textContent =
            'Devis calculé pour ' + resultat.ville + '.';

    } catch (error) {
        if (versionRequete === versionChamps) {
            afficherErreur(
                error instanceof Error
                    ? error.message
                    : 'Erreur de calcul du devis.'
            );

            statutElement.textContent = 'Devis indisponible.';
        }

    } finally {
        devisEnCours = false;
        calculerButton.disabled = false;
        calculerButton.textContent = 'Recalculer mon devis';
    }
}

personnesInput.addEventListener('input', () => {
    invaliderDevis();
    afficherPrixIndicatif();
});

adresseInput.addEventListener('input', invaliderDevis);
villeInput.addEventListener('input', invaliderDevis);

calculerButton.addEventListener('click', calculerDevis);

form.addEventListener('submit', event => {
    if (
        !devisValide ||
        devisEnCours ||
        prixAccepteInput.value === ''
    ) {
        event.preventDefault();

        afficherErreur(
            'Veuillez calculer un devis valide avant de commander.'
        );
        return;
    }

    validerButton.disabled = true;
    validerButton.textContent = 'Enregistrement en cours...';
});

afficherPrixIndicatif();
invaliderDevis();
</script>

</body>
</html>
