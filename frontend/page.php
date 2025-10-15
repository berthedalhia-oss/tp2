<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mon site avec Bootstrap</title>
  <!-- Bootstrap CSS -->
    <link href="../bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</head>
<body class="d-flex flex-column min-vh-100">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
      <a class="navbar-brand" href="../frontend/index.php">Accueil</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
    </div>
  </nav>

  <!-- Contenu principal ( dashbord )-->
  <main class="flex-grow-1 d-flex align-items-center justify-content-center text-center">
    <div class="container">
      <h1 class="display-5 text-primary">Nouvelle Page !</h1>
      <p class="lead">Bienvenue sur mon site avec Bootstrap &#128526;</p>
      <button class="btn btn-success" onclick="alert('Bonjour les trois 👋')">Clique-moi</button>
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-primary text-center py-3 mt-auto border-top">
    &copy; 2025 - <b>IUGM</b>
  </footer>

 </body>
</html>
