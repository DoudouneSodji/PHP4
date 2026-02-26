<?php 
/**
 * CRUD : Ajouter, Lister, Modifier, Supprimer
 */
?>

<h1 class="text-center mb-4">Gestion des Niveaux</h1>

<!-- Messages de succès -->
<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php 
            if ($_GET['success'] == 'ajout') echo " Niveau ajouté avec succès !";
            if ($_GET['success'] == 'modification') echo " Niveau modifié avec succès !";
            if ($_GET['success'] == 'suppression') echo " Niveau supprimé avec succès !";
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <!-- FORMULAIRE AJOUT/MODIFICATION -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5><?= $niveau_a_modifier ? "Modifier" : "Ajouter" ?> un niveau</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="Traitement/action.php">
                    <input type="hidden" name="a_faire" value="<?= $niveau_a_modifier ? "modifier" : "ajouter" ?>">
                    <?php if ($niveau_a_modifier): ?>
                        <input type="hidden" name="id" value="<?= $niveau_a_modifier['id_niveau'] ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Nom du niveau *</label>
                        <input type="text" class="form-control" name="nom_niveau" required
                               value="<?= $niveau_a_modifier['nom_niveau'] ?? '' ?>"
                               placeholder="">
                    </div>

                    <button type="submit" class="btn btn-success w-100" name="ajoutNiveau">
                        <?= $niveau_a_modifier ? " Modifier" : " Ajouter" ?>
                    </button>
                    
                    <?php if ($niveau_a_modifier): ?>
                        <a href="index.php?page=indexNiveau" class="btn btn-secondary w-100 mt-2">Annuler</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <!-- LISTE DES NIVEAUX -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5>Liste des Niveaux (<?= count($niveaux) ?>)</h5>
            </div>
            <div class="card-body">
                <?php if (count($niveaux) > 0): ?>
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nom du Niveau</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($niveaux as $n): ?>
                                <tr>
                                    <td><?= $n['id_niveau'] ?></td>
                                    <td><strong><?= htmlspecialchars($n['nom_niveau']) ?></strong></td>
                                    <td>
                                        <a href="index.php?page=indexNiveau&idNiveauModif=<?= $n['id_niveau'] ?>"
                                           class="btn btn-sm btn-warning"> Modifier</a>
                                        <a href="Traitement/action.php?idNiveauSup=<?= $n['id_niveau'] ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Supprimer ce niveau ?')"> Supprimer</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert alert-info">Aucun niveau enregistré.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>