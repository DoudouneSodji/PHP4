<?php 
/**
 * CRUD + Association Modules Classes
 */
?>

<h1 class="text-center mb-4">Gestion des Modules</h1>


<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php 
            if ($_GET['success'] == 'ajout') echo " Module ajouté !";
            if ($_GET['success'] == 'modification') echo "Module modifié !";
            if ($_GET['success'] == 'suppression') echo " Module supprimé !";
            if ($_GET['success'] == 'ajout_association') echo " Module assigné à la classe !";
            if ($_GET['success'] == 'retrait') echo " Module retiré de la classe !";
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>


<div class="row">
    <!-- FORMULAIRE -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5><?= $module_a_modifier ? "Modifier" : "Ajouter" ?> un module</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="Traitement/action.php">
                    <input type="hidden" name="a_faire" value="<?= $module_a_modifier ? "modifier" : "ajouter" ?>">
                    <?php if ($module_a_modifier): ?>
                        <input type="hidden" name="id" value="<?= $module_a_modifier['id_module'] ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label>Code du module</label>
                        <input type="text" class="form-control" name="code_module" required
                               value="<?= $module_a_modifier['code_module'] ?? '' ?>"
                               placeholder="">
                    </div>

                    <div class="mb-3">
                        <label>Nom du module</label>
                        <input type="text" class="form-control" name="nom_module" required
                               value="<?= $module_a_modifier['nom_module'] ?? '' ?>"
                               placeholder="">
                    </div>

                    <div class="mb-3">
                        <label>Description</label>
                        <textarea class="form-control" name="description" rows="3"><?= $module_a_modifier['description'] ?? '' ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-success w-100" name="ajoutModule">
                        <?= $module_a_modifier ? " Modifier" : " Ajouter" ?>
                    </button>
                    
                    <?php if ($module_a_modifier): ?>
                        <a href="index.php?page=indexMod" class="btn btn-secondary w-100 mt-2">Annuler</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <!-- LISTE -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5>Liste des Modules (<?= count($modules) ?>)</h5>
            </div>
            <div class="card-body">
                <?php if (count($modules) > 0): ?>
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Code</th>
                                <th>Nom du Module</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($modules as $m): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($m['code_module']) ?></strong></td>
                                    <td><?= htmlspecialchars($m['nom_module']) ?></td>
                                    <td><small><?= htmlspecialchars(substr($m['description'], 0, 40)) ?>...</small></td>
                                    <td>
                                        <a href="index.php?page=indexMod&idModuleModif=<?= $m['id_module'] ?>"
                                           class="btn btn-sm btn-warning">Modifier</a>
                                        <a href="Traitement/action.php?idModuleSup=<?= $m['id_module'] ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Supprimer ce module ?')">Supprimer</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert alert-info">Aucun module enregistré.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>




