<?php
// Connexion à la base de données
$host = "localhost";
$user = "root";
$password = "";
$dbname = "aidez moi";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Échec de la connexion : " . $conn->connect_error);
}

$success = false;
$message = "";

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['dateEvenement'] ?? '';
    $type = $_POST['typeViolence'] ?? '';
    $description = $_POST['description'] ?? '';
    $lieu = $_POST['lieuEvenement'] ?? '';

    // Préparation de l'insertion
    $stmt = $conn->prepare("INSERT INTO alerte (date_evenement, type_violence, description, lieu_evenement) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $date, $type, $description, $lieu);

    if ($stmt->execute()) {
        $success = true;
        $message = "Alerte enregistrée avec succès.";
    } else {
        $message = "Erreur lors de l'enregistrement : " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Formulaire d'Alerte</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow-lg">
    <div class="card-header bg-primary text-white">
      <h4 class="mb-0">Soumettre une alerte</h4>
    </div>
    <div class="card-body">

      <!-- Message affiché après succès ou erreur -->
      <?php if ($message): ?>
        <div id="messageBox" class="alert <?= $success ? 'alert-success' : 'alert-danger' ?>" role="alert" style="display: none;">
          <?= htmlspecialchars($message) ?>
        </div>
      <?php endif; ?>

      <form method="POST">
        <!-- Date de l'événement -->
        <div class="mb-3">
          <label for="dateEvenement" class="form-label">Date de l'événement</label>
          <input type="date" class="form-control" id="dateEvenement" name="dateEvenement" required>
        </div>

        <!-- Type de violence -->
        <div class="mb-3">
          <label for="typeViolence" class="form-label">Type de violence</label>
          <select class="form-select" id="typeViolence" name="typeViolence" required>
            <option value="">-- Sélectionnez --</option>
            <option>Violence physique</option>
            <option>Violence verbale</option>
            <option>Violence psychologique</option>
            <option>Violence sexuelle</option>
            <option>Autre</option>
          </select>
        </div>

        <!-- Description -->
        <div class="mb-3">
          <label for="description" class="form-label">Description</label>
          <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
        </div>

        <!-- Lieu -->
        <div class="mb-3">
          <label for="lieu" class="form-label">Lieu de l'événement</label>
          <input type="text" class="form-control" id="lieu" name="lieuEvenement" required>
        </div>

        <!-- Bouton -->
        <div class="d-flex justify-content-end">
          <button type="submit" class="btn btn-success">Envoyer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Script pour afficher le message puis rediriger automatiquement -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const messageBox = document.getElementById("messageBox");
    if (messageBox) {
      setTimeout(() => {
        messageBox.style.display = "block";
      }, 1000); // Affiche après 1 seconde

      <?php if ($success): ?>
        setTimeout(() => {
          window.location.href = "index.php"; // Redirection automatique vers l'accueil après 6 secondes
        }, 6000);
      <?php endif; ?>
    }
  });
</script>

</body>
</html>
