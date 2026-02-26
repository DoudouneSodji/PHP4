<?php include_once 'Traitement/action.php' ?>

<h1 class="text-center mb-4">Gestion des Classes</h1>


<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php 
            if ($_GET['success'] == 'ajout')        echo "Classe ajoutée avec succès !";
            if ($_GET['success'] == 'modification') echo "Classe modifiée avec succès !";
            if ($_GET['success'] == 'suppression')  echo "Classe supprimée avec succès !";
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">

   
    <div class="col-md-4 mb-4">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <?= $classe_a_modifier ? "Modifier une classe" : "Ajouter une classe" ?>
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="Traitement/action.php">

                    <input type="hidden" name="a_faire" 
                           value="<?= $classe_a_modifier ? 'modifier' : 'ajouter' ?>">

                    <?php if ($classe_a_modifier): ?>
                        <input type="hidden" name="id" value="<?= $classe_a_modifier['id_classe'] ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Nom de la classe</label>
                        <input type="text" class="form-control" name="nom_classe" required
                               value="<?= htmlspecialchars($classe_a_modifier['nom_classe'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Niveau</label>
                        <select class="form-select" name="id_niveau" required>
                            <option value="">Sélectionner un niveau</option>
                            <?php foreach ($niveaux as $niv): ?>
                                <option value="<?= $niv['id_niveau'] ?>"
                                    <?= $classe_a_modifier && $classe_a_modifier['id_niveau'] == $niv['id_niveau'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($niv['nom_niveau']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success" name="ajoutClasse">
                            <?= $classe_a_modifier ? "Enregistrer les modifications" : "Ajouter la classe" ?>
                        </button>
                        <?php if ($classe_a_modifier): ?>
                            <a href="index.php?page=indexClasse" class="btn btn-secondary">Annuler</a>
                        <?php endif; ?>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!-- LISTE DES CLASSES -->
    <div class="col-md-8 mb-4">
        <div class="card shadow">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0">Liste des Classes (<?= count($classes) ?>)</h5>
            </div>
            <div class="card-body">

                <?php if (count($classes) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Classe</th>
                                    <th>Niveau</th>
                                    <th>Étudiants</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($classes as $c): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($c['id_classe']) ?></td>
                                        <td><strong><?= htmlspecialchars($c['nom_classe']) ?></strong></td>
                                        <td>
                                            <span class="badge bg-primary">
                                                <?= htmlspecialchars($c['nom_niveau']) ?>
                                            </span>
                                        </td>
                                        <td>
                                          
                                            <span class="badge bg-success">
                                                <?= $c['nb_etudiants'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="index.php?page=indexClasse&idClasseModif=<?= $c['id_classe'] ?>"
                                               class="btn btn-sm btn-warning">Modifier</a>

                                            <a href="Traitement/action.php?idClasseSup=<?= $c['id_classe'] ?>"
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Supprimer cette classe et tous ses étudiants ?');">
                                               Supprimer
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info text-center">
                        <p class="mb-0">Aucune classe enregistrée pour le moment.</p>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>