<?php
    include '../backend/get_personnes.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Web - Liste des personnes</title>
  <!-- Bootstrap CSS et JS-->

    <link href="../assets/css/monstyle.css" rel="stylesheet">
    <script src="../assets/js/monscript.js" defer></script>

    <link href="../bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../bootstrap/font/bootstrap-icons.css" rel="stylesheet">
    <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Accueil</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
          <li class="nav-item"><a class="nav-link active" href="../frontend/page.php">Fermer</a></li>
        </ul>
      </div>
    </div>
  </nav>


  <div class="container-fluid">
      <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-2 d-none d-md-block sidebar">
          <div class="position-sticky">
            <ul class="nav flex-column">
              <li class="nav-item"><a href="#" class="nav-link">🏠 Accueil</a></li>
              <li class="nav-item"><a href="#" class="nav-link">📊 Statistiques</a></li>
              <li class="nav-item"><a href="#" class="nav-link">⚙️ Paramètres</a></li>
              <li class="nav-item"><a href="#" class="nav-link">👤 Profil</a></li>
            </ul>
          </div>
        </nav>

        <!-- Dashboard -->
        <div class="col-md-8 ">
          <h2 class="text-center ">Bienvenue sur mon site web &#128526;</h2><br>

          <!-- Boutons avec Tooltip / Infobulle / Popup -->
          <div class="mb-4">
            <button type="button" 
                    class="btn btn-success btn-sm" 
                    data-bs-toggle="modal" 
                    data-bs-target="#ajoutModal">
                Ajout personne
            </button>
            <button type="button" 
                    class="btn btn-warning" 
                    data-bs-toggle="tooltip" 
                    data-bs-placement="top" 
                    title="Bonjour Mimi ! Voici une infobulle ">
                infobulle
            </button>

          </div>


          <!-- Cartes Dashboard -->
          <div class="row">
            <div class="col-md-4 mb-3">
              <div class="card p-3 shadow-sm">
                <h5 class="card-title">Utilisateurs</h5>
                <p class="card-text">Nombre total: 150</p>
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <div class="card p-3 shadow-sm">
                <h5 class="card-title">Ventes</h5>
                <p class="card-text">Chiffre: 1 200 €</p>
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <div class="card p-3 shadow-sm">
                <h5 class="card-title">Commandes</h5>
                <p class="card-text">Aujourd'hui: 45</p>
              </div>
            </div>
          </div>


          <!-- tableau -->
              <div class="card shadow p-4">
                  <h5 class="card-title mb-3">Liste des personnes</h5>
                  <table class="table table-bordered table-striped align-middle">
                      <thead class="table-dark">
                          <tr>
                              <th>ID</th>
                              <th>Nom</th>
                              <th>Âge</th>
                              <th>Action</th>
                          </tr>
                      </thead>
                      <tbody>
                      <?php foreach($results as $perso) : ?>
                          <tr id="row-<?= $perso["id"] ?>">
                              <td><?= $perso["id"] ?></td>
                              <td><?= $perso["nom"] ?></td>
                              <td><?= $perso["age"] ?></td>
                              <td class="text-center" style="width: 120px;">
                                  <!-- Bouton Éditer -->
                                  <button class="btn btn-warning btn-sm" 
                                          data-bs-toggle="modal" 
                                          data-bs-target="#editModal" 
                                          data-id="<?= $perso['id'] ?>" 
                                          data-nom="<?= $perso['nom'] ?>" 
                                          data-age="<?= $perso['age'] ?>">
                                      <i class="bi bi-pencil"></i>
                                  </button>

                                  <!-- Bouton Supprimer -->
                                  <button class="btn btn-danger btn-sm" 
                                          data-bs-toggle="modal" 
                                          data-bs-target="#deleteModal" 
                                          data-id="<?= $perso['id'] ?>">
                                      <i class="bi bi-trash"></i>
                                  </button>
                              </td>

                          </tr>
                      <?php endforeach; ?>
                      </tbody>
                  </table>
              </div>
        </div>
      </div>
  </div>

  <!-- Footer -->
  <footer class="bg-primary text-center py-3 mt-auto border-top">
    &copy; 2025 - <b>IUGM</b>
  </footer>

<!-- Modal Ajout -->
<div class="modal fade" id="ajoutModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title ">Inscription</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body">
        <!-- Colonne formulaire -->
        <div class="col-md-11 mx-auto ">
            <div class="card shadow p-4">
                <form method="post" action="../backend/add_personne.php">
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom</label>
                        <input type="text" class="form-control" id="nom" name="nom" placeholder="Entrez votre nom" required>
                    </div>

                    <div class="mb-3">
                        <label for="age" class="form-label">Âge</label>
                        <input type="number" class="form-control" id="age" name="age" placeholder="Entrez votre âge" required>
                    </div>
                    <button type="submit" class="btn btn-success">Ajouter</button>
                </form>
            </div>
        </div>
      </div>
      
      <div class="modal-footer">
      </div>
    </div>
  </div>
</div>

<!-- Modal Edite -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning text-white">
        <h5 class="modal-title">Modifier personne</h5>
      </div>
      <div class="modal-body">
        <form method="post" action="../backend/update_personne.php">
            <input type="hidden" id="edit-id" name="id">
            
            <div class="mb-3">
                <label for="edit-nom" class="form-label">Nom</label>
                <input type="text" class="form-control" id="edit-nom" name="nom" required>
            </div>

            <div class="mb-3">
                <label for="edit-age" class="form-label">Âge</label>
                <input type="number" class="form-control" id="edit-age" name="age" required>
            </div>

            <button type="submit" class="btn btn-success w-100">Enregistrer</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal Suppresion -->
<div class="modal fade" id="deleteModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Confirmer la suppression</h5>
      </div>
      <div class="modal-body">
        <p>Voulez-vous vraiment supprimer cette personne ?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        
        <!-- Formulaire suppression -->
        <form method="post" action="../backend/delete_personne.php">
          <input type="hidden" id="delete-id" name="id">
          <button type="submit" class="btn btn-danger">Supprimer</button>
        </form>
      </div>
    </div>
  </div>
</div>



</body>


<script>
    
  var editPerso = document.getElementById('editModal')
  editPerso.addEventListener('show.bs.modal', function (e) {

   // Récupérer les données stockées
    var id = e.relatedTarget.getAttribute('data-id')
    var nom = e.relatedTarget.getAttribute('data-nom')
    var age = e.relatedTarget.getAttribute('data-age')

    // Remplir le formulaire du modal
    document.getElementById('edit-id').value = id
    document.getElementById('edit-nom').value = nom
    document.getElementById('edit-age').value = age
  })

  var deletePerso = document.getElementById('deleteModal')
  deletePerso.addEventListener('show.bs.modal', function (e) {
    var id = e.relatedTarget.getAttribute('data-id')
    document.getElementById('delete-id').value = id
  })

</script>


</html>



