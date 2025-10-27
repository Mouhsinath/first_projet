<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Suivi de votre demande</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow">
          <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Suivi de votre demande</h4>
          </div>
          <div class="card-body">

            <p class="mb-4">
              Un code de suivi vous a été envoyé par <strong>SMS</strong> ou <strong>email</strong>.<br>
              Veuillez entrer ce code ci-dessous pour accéder au statut de votre alerte.
            </p>

            <form action="suivi.php" method="POST">
              <div class="mb-3">
                <label for="code" class="form-label">Code de suivi</label>
                <input type="text" class="form-control" id="code" name="code" placeholder="Ex: ABC123" required>
              </div>
              <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">Consulter</button>
              </div>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
