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

// Initialisation
$message = "";
$success = false;

// Traitement du formulaire s’il a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = isset($_POST['nom']) ? $_POST['nom'] : '';
    $prenom = isset($_POST['prenom']) ? $_POST['prenom'] : '';
    $telephone = isset($_POST['telephone']) ? $_POST['telephone'] : '';
    $lien_parente = isset($_POST['lien_parente']) ? $_POST['lien_parente'] : '';
    $denonciation = isset($_POST['denonciation']) ? $_POST['denonciation'] : '';
    $lieu = isset($_POST['lieu']) ? $_POST['lieu'] : '';

    // Preuve (fichier)
    $preuve = '';
    if (isset($_FILES['preuve']) && $_FILES['preuve']['error'] === 0) {
        $uploadDir = 'uploads/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $filename = basename($_FILES['preuve']['name']);
        $targetFile = $uploadDir . time() . '_' . $filename;
        if (move_uploaded_file($_FILES['preuve']['tmp_name'], $targetFile)) {
            $preuve = $targetFile;
        }
    }

    // Insertion en base
    $stmt = $conn->prepare("INSERT INTO temoin (nom, prenom, telephone, lien_parente, denonciation, preuve, lieu) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $nom, $prenom, $telephone, $lien_parente, $denonciation, $preuve, $lieu);

    if ($stmt->execute()) {
        $success = true;
        $message = "Témoin ajouté avec succès.";
    } else {
        $message = "Erreur lors de l'enregistrement : " . $stmt->error;
    }

    if ($stmt->execute()) {
        // Redirection après succès
        header("Location: alerte.php");
        exit(); // Important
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
  <title>Formulaire Témoin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow-lg">
    <div class="card-header bg-primary text-white">
      <h4 class="mb-0">Formulaire de Témoin</h4>
    </div>
    <div class="card-body">

      <?php if (!empty($message)): ?>
        <div class="alert <?= $success ? 'alert-success' : 'alert-danger' ?>" role="alert">
          <?= htmlspecialchars($message) ?>
        </div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data">

        <div class="row mb-3">
          <div class="col-md-6">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" class="form-control" id="nom" name="nom" required>
          </div>
          <div class="col-md-6">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" class="form-control" id="prenom" name="prenom" required>
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-6">
            <label for="telephone" class="form-label">Téléphone</label>
            <input type="tel" class="form-control" id="telephone" name="telephone" required>
          </div>
          <div class="col-md-6">
            <label for="lien_parente" class="form-label">Lien de parenté</label>
            <select class="form-control" id="lien_parente" name="lien_parente" required>
              <option value="">-- Sélectionnez --</option>
              <option value="Parent">Parent</option>
              <option value="Ami">Ami</option>
              <option value="Voisin">Voisin</option>
              <option value="Collègue">Collègue</option>
              <option value="Inconnu">Inconnu</option>
            </select>
          </div>
        </div>

        <div class="mb-3">
          <label for="denonciation" class="form-label">Dénonciation</label>
          <textarea class="form-control" id="denonciation" name="denonciation" rows="4" required></textarea>
        </div>

        <div class="mb-3">
          <label for="preuve" class="form-label">Preuve (image, facultatif)</label>
          <input type="file" class="form-control" id="preuve" name="preuve" accept="image/*">
        </div>

        <div class="mb-3">
          <label for="lieu" class="form-label">Lieu</label>
          <input type="text" class="form-control" id="lieu" name="lieu" required>
        </div>

        <div class="d-flex justify-content-end">
          <button type="submit" class="btn btn-success">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
