<?php
$success = false;
$message = "";

// Connexion à la base de données
$host = "localhost";
$user = "root";
$password = "";
$dbname = "aidez moi";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $email = $_POST['email'] ?? '';
    $telephone = $_POST['telephone'] ?? '';
    $date_naissance = $_POST['date_naissance'] ?? '';
    $profession = $_POST['profession'] ?? '';
    $situation_matrimoniale = $_POST['situation_matrimoniale'] ?? '';

    $stmt = $conn->prepare("INSERT INTO victime (nom, prenom, email, telephone, date_naissance, profession, situation_matrimoniale) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $nom, $prenom, $email, $telephone, $date_naissance, $profession, $situation_matrimoniale);

    if ($stmt->execute()) {
        $success = true;
        $message = "Enregistrement réussi !";
    } else {
        $message = "Erreur : " . $stmt->error;
    }

    if ($stmt->execute()) {
        header("Location: alerte.php");
        exit();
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
  <title>Formulaire Professionnel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow-lg">
    <div class="card-header bg-primary text-white">
      <h4 class="mb-0">Enregistrez-vous</h4>
    </div>
    <div class="card-body">

      <?php if (!empty($message)): ?>
        <div class="alert <?= $success ? 'alert-success' : 'alert-danger' ?>" role="alert">
          <?= htmlspecialchars($message) ?>
        </div>
      <?php endif; ?>

      <form method="POST">

        <div class="row mb-3">
          <div class="col-md-6">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" class="form-control" id="nom" name="nom" required>
          </div>
          <div class="col-md-6">
            <label for="prenom" class="form-label">Prénoms</label>
            <input type="text" class="form-control" id="prenom" name="prenom" required>
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-6">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>
          <div class="col-md-6">
            <label for="telephone" class="form-label">Téléphone</label>
            <input type="tel" class="form-control" id="telephone" name="telephone" required>
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-6">
            <label for="naissance" class="form-label">Date de naissance</label>
            <input type="date" class="form-control" id="naissance" name="date_naissance" required>
          </div>
          <div class="col-md-6">
            <label for="profession" class="form-label">Profession</label>
            <input type="text" class="form-control" id="profession" name="profession" required>
          </div>
        </div>

        <div class="mb-3">
          <label for="situation" class="form-label">Situation matrimoniale</label>
          <select class="form-select" id="situation" name="situation_matrimoniale" required>
            <option value="">-- Choisissez --</option>
            <option>Célibataire avec enfant</option>
            <option>Célibataire sans enfant</option>
            <option>Marié(e)</option>
            <option>Divorcé(e)</option>
            <option>Veuf/Veuve</option>
          </select>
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
