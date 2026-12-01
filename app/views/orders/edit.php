<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function escapeEdit(mixed $value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

$staff = $staff ?? false;
$orderId = (int) $order['id'];
$menuId = (int) $order['menu_id'];
$nombrePersonnes = (int) $order['nombre_personnes'];

// Séparer l'adresse et la ville enregistrées.
// Exemple : "12 rue Victor Hugo, Bordeaux".
$adresseComplete = (string) $order['adresse_livraison'];
$positionVirgule = strrpos($adresseComplete, ',');

if ($positionVirgule !== false) {
    $adresse = trim(substr($adresseComplete, 0, $positionVirgule));
    $ville = trim(substr($adresseComplete, $positionVirgule + 1));
} else {
    $adresse = $adresseComplete;
    $ville = '';
}

$datePrestation = (string) $order['date_prestation'];
$heureLivraison = substr(
    (string) $order['heure_livraison'],
    0,
    5
);

$prixTotal = number_format(
    (float) $order['prix_total'],
    2,
    ',',
    ' '
);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>Modifier ma commande - Vite & Gourmand</title>

    <link
        href="/assets/bootstrap/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <link rel="stylesheet" href="/assets/css/style.css">
</head>

<body class="bg-light">

<main class="container py-5" style="max-width: 850px;">

    <a
        href="<?= $staff ? '/employe' : '/commandes/' . $orderId ?>"
        class="btn btn-outline-secondary mb-4"
    >
        <?= $staff ? 'Retour aux commandes' : 'Retour à ma commande' ?>
    </a>

    <div class="card shadow-sm">

        <div class="card-body p-4">

            <h1 class="h3 mb-3">
                Modifier la commande n°<?= $orderId ?>
            </h1>

            <p class="text-muted">
                <?= $staff
                    ? 'Modification apres accord du client.'
                    : "Vous pouvez modifier votre commande tant qu'elle est en attente."
                ?>
            </p>

            <div class="alert alert-info">
                <strong>Menu :</strong>
                <?= escapeEdit($order['menu_titre']) ?>

                <p class="mb-0 mt-2">
                    Le menu choisi ne peut pas être modifié.
                </p>
            </div>

            <form
                id="editOrderForm"
                action="<?= $staff ? '/employe' : '' ?>/commandes/<?= $orderId ?>/modifier"
                method="POST"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= escapeEdit($_SESSION['csrf_token']) ?>"
                >

                <input
                    type="hidden"
                    id="menu_id"
                    value="<?= $menuId ?>"
                >

                <input
                    type="hidden"
                    name="prix_accepte_centimes"
                    id="prix_accepte_centimes"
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
                        min="1"
                        value="<?= $nombrePersonnes ?>"
                        required
                    >

                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">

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
                            value="<?= escapeEdit($datePrestation) ?>"
                            required
                        >

                    </div>

                    <div class="col-md-6 mb-3">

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
                            value="<?= escapeEdit($heureLivraison) ?>"
                            required
                        >

                    </div>

                </div>

                <div class="mb-3">

                    <label
                        for="adresse_livraison"
                        class="form-label"
                    >
                        Adresse de livraison
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="adresse_livraison"
                        name="adresse_livraison"
                        value="<?= escapeEdit($adresse) ?>"
                        required
                    >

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
                        value="<?= escapeEdit($ville) ?>"
                        required
                    >

                </div>

                <hr>

                <?php if ($staff): ?>

                    <div class="alert alert-info">
                        <strong>Client :</strong>
                        <?= escapeEdit($order['prenom'] . ' ' . $order['nom']) ?>
                        <div><?= escapeEdit($order['email']) ?></div>
                        <div><?= escapeEdit($order['telephone']) ?></div>
                    </div>

                    <div class="mb-3">
                        <label for="mode_contact" class="form-label">
                            Mode de contact
                        </label>

                        <select id="mode_contact" name="mode_contact"
                                class="form-select" required>
                            <option value="">Selectionner</option>
                            <option value="telephone">Telephone</option>
                            <option value="email">Email</option>
                        </select>
                    </div>

                    <div class="form-check mb-4">
                        <input type="checkbox"
                               class="form-check-input"
                               id="contact_confirme"
                               name="contact_confirme"
                               value="1" required>

                        <label class="form-check-label" for="contact_confirme">
                            Je confirme avoir contacte le client
                            et obtenu son accord.
                        </label>
                    </div>

                <?php endif; ?>

                <h2 class="h5 mb-3">
                    Nouveau devis
                </h2>

                <div class="alert alert-secondary">
                    <p class="mb-1">
                        Ancien total :
                        <strong><?= $prixTotal ?> €</strong>
                    </p>

                    <p class="mb-1">
                        Nouveau total :
                        <strong id="nouveauTotal">À calculer</strong>
                    </p>

                    <p class="mb-0">
                        Frais de livraison :
                        <strong id="fraisLivraison">—</strong>
                    </p>
                </div>

                <div
                    id="messageDevis"
                    class="alert alert-warning"
                >
                    Calculez votre devis avant de confirmer.
                </div>

                <div class="d-flex flex-wrap gap-2">

                    <button
                        type="button"
                        id="calculerDevis"
                        class="btn btn-outline-primary"
                    >
                        Recalculer le devis
                    </button>

                    <button
                        type="submit"
                        id="confirmerModification"
                        class="btn btn-success"
                        disabled
                    >
                        Confirmer les modifications
                    </button>

                </div>

            </form>

        </div>

    </div>

</main>

<script>
const form = document.getElementById('editOrderForm');

const boutonCalculer = document.getElementById('calculerDevis');
const boutonConfirmer = document.getElementById('confirmerModification');

const nouveauTotal = document.getElementById('nouveauTotal');
const fraisLivraison = document.getElementById('fraisLivraison');
const messageDevis = document.getElementById('messageDevis');

const prixAccepte = document.getElementById('prix_accepte_centimes');

const champs = [
    'nombre_personnes',
    'date_prestation',
    'heure_livraison',
    'adresse_livraison',
    'ville_livraison'
];

// Dès qu'un champ change, le devis précédent est invalidé.
function invaliderDevis() {
    prixAccepte.value = '';
    boutonConfirmer.disabled = true;

    nouveauTotal.textContent = 'À calculer';
    fraisLivraison.textContent = '—';

    messageDevis.className = 'alert alert-warning';
    messageDevis.textContent =
        'Veuillez recalculer le devis avant de confirmer.';
}

champs.forEach(function(id) {
    document.getElementById(id).addEventListener(
        'input',
        invaliderDevis
    );
});

function afficherPrix(centimes) {
    return (centimes / 100).toLocaleString(
        'fr-FR',
        {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }
    ) + ' €';
}

boutonCalculer.addEventListener('click', async function() {

    if (!form.reportValidity()) {
        return;
    }

    invaliderDevis();
    boutonCalculer.disabled = true;

    messageDevis.className = 'alert alert-info';
    messageDevis.textContent = 'Calcul du devis en cours...';

    const donnees = {
        menu_id: Number(
            document.getElementById('menu_id').value
        ),
        nombre_personnes: Number(
            document.getElementById('nombre_personnes').value
        ),
        date_prestation: document.getElementById(
            'date_prestation'
        ).value,
        heure_livraison: document.getElementById(
            'heure_livraison'
        ).value,
        adresse_livraison: document.getElementById(
            'adresse_livraison'
        ).value,
        ville_livraison: document.getElementById(
            'ville_livraison'
        ).value
    };

    try {
        const response = await fetch('/api/livraison/devis', {
            method: 'POST',
            body: new URLSearchParams({
                ...donnees,
                order_id: '<?= $orderId ?>',
                csrf_token: form.elements.csrf_token.value
            })
        });

        const devis = await response.json();

        if (!response.ok) {
            throw new Error(
                devis.error || devis.message ||
                'Impossible de calculer le devis.'
            );
        }

        // Les champs attendus sont les mêmes que
        // ceux du formulaire de création de commande.
        const total = Number(devis.prix_total_centimes);
        const livraison = Number(devis.frais_livraison_centimes);

        if (
            !Number.isSafeInteger(total) ||
            total < 0 ||
            !Number.isSafeInteger(livraison) ||
            livraison < 0
        ) {
            throw new Error(
                'Format du devis invalide.'
            );
        }

        nouveauTotal.textContent = afficherPrix(total);
        fraisLivraison.textContent = afficherPrix(livraison);

        prixAccepte.value = String(total);
        boutonConfirmer.disabled = false;

        messageDevis.className = 'alert alert-success';
        messageDevis.textContent =
            'Devis calculé. Vous pouvez confirmer.';

    } catch (error) {
        messageDevis.className = 'alert alert-danger';
        messageDevis.textContent = error.message;

    } finally {
        boutonCalculer.disabled = false;
    }
});

form.addEventListener('submit', function(event) {
    if (
        boutonConfirmer.disabled ||
        prixAccepte.value === ''
    ) {
        event.preventDefault();
    }
});
</script>

</body>
</html>
