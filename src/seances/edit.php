<?php
session_start();
require __DIR__ . '/../config/database.php';
require __DIR__ . '/_validation.php';

// 1. Récupérer et vérifier l'identifiant
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

// 2. Charger la séance existante
$stmt = $pdo->prepare('SELECT * FROM seances WHERE id = :id');
$stmt->execute([':id' => $id]);
$seance = $stmt->fetch();

if (!$seance) {
    $_SESSION['flash'] = 'Séance introuvable.';
    header('Location: index.php');
    exit;
}

$errors = [];
// Valeurs initiales du formulaire = valeurs en base
$old = [
    'titre'       => $seance['titre'],
    'description' => $seance['description'],
    'date_seance' => date('Y-m-d\TH:i', strtotime($seance['date_seance'])),
    'capacite'    => (string) $seance['capacite'],
    'prix'        => (string) $seance['prix'],
    'niveau'      => $seance['niveau'],
    'age_minimum' => (string) $seance['age_minimum'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($old) as $champ) {
        $old[$champ] = trim($_POST[$champ] ?? '');
    }

    $errors = validerSeance($old);

    if (empty($errors)) {
        $sql = 'UPDATE seances
                SET titre = :titre, description = :description, date_seance = :date_seance,
                    capacite = :capacite, prix = :prix, niveau = :niveau, age_minimum = :age_minimum
                WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titre'       => $old['titre'],
            ':description' => $old['description'],
            ':date_seance' => date('Y-m-d H:i:s', strtotime($old['date_seance'])),
            ':capacite'    => (int) $old['capacite'],
            ':prix'        => (float) $old['prix'],
            ':niveau'      => $old['niveau'],
            ':age_minimum' => (int) $old['age_minimum'],
            ':id'          => $id,
        ]);

        $_SESSION['flash'] = 'La séance a été modifiée avec succès.';
        header('Location: index.php');
        exit;
    }
}

$libelleBouton = 'Mettre à jour';
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>AstroNight | Edit Session</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700;800&family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="edit.css">
</head>

<body>
    <header class="site-header">
        <a class="logo" href="index.php">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="m3 10 14-7 3 6-14 6zM11 13l-4 9M12 13l5 9M12 13v8" />
            </svg>
            AstroNight
        </a>
        <a class="back" href="index.php">Back to sessions</a>
    </header>

    <main>
        <div class="intro">
            <h1>Edit session</h1>
            <p>Update the details of this observation night.</p>
        </div>
        
        <?php if ($erreur): ?>
            <p><?= htmlspecialchars($erreur) ?></p>
        <?php endif; ?>

        <form class="panel" action="" method="post">
            <input type="hidden" name="id" value="1">

            <div class="field full">
                <label for="titre">Title</label>
                <input type="text" id="titre" name="titre" value="<?= $old['titre']?>" placeholder="Saturn &amp; Lunar Crater Tour" maxlength="150" required>
            </div>

            <div class="field full">
                <label for="description">Description / telescope</label>
                <textarea id="description" name="description" rows="4" placeholder="PlaneWave CDK20 Telescope" required> <?= $old['description']?></textarea>
            </div>

            <div class="field">
                <label for="date_seance">Date and time</label>
                <input type="datetime-local" id="date_seance" name="date_seance" value="<?= $old['date_seance']?>" required>
            </div>

            <div class="field">
                <label for="niveau">Level</label>
                <select id="niveau" name="niveau" required>
                    <option value="" disabled>Choose a level</option>
                    <option value="Débutant" <?=$old['niveau']=="debutant"? 'selected':'' ?>> Débutant</option>
                    <option value="Intermédiaire" <?=$old['niveau']=="intermediaire"? 'selected':'' ?>>Intermédiaire</option>
                    <option value="Avancé" <?=$old['niveau']=="avance"? 'selected':'' ?>>Avancé</option>
                </select>
            </div>

            <div class="field">
                <label for="prix">Price per person (DH)</label>
                <input type="number" id="prix" name="prix" value="150.00" min="0" step="0.01" placeholder="150.00" value="<?= $old['prix']?>" required>
            </div>

            <div class="field">
                <label for="capacite">Capacity (spots)</label>
                <input type="number" id="capacite" name="capacite" value="<?= $old['prix']?>" min="1" step="1" placeholder="8" required>
            </div>

            <div class="buttons full">
                <a class="cancel" href="index.php">Cancel</a>
                <button type="submit">Save changes</button>
            </div>
        </form>
    </main>
</body>

</html>
