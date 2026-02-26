<?php 
/**
 * CRUD : Ajouter, Lister, Modifier, Supprimer
 */
?>

<h1 class="text-center mb-4">Gestion des Notes</h1>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php 
            if ($_GET['success'] == 'ajout') echo " Note enregistrée !";
            if ($_GET['success'] == 'modification') echo " Note modifiée !";
            if ($_GET['success'] == 'suppression') echo " Note supprimée !";
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <!-- FORMULAIRE -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5><?= $evaluation_a_modifier ? "Modifier" : "Ajouter" ?> une note</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="Traitement/action.php">
                    <input type="hidden" name="a_faire" value="<?= $evaluation_a_modifier ? "modifier" : "ajouter" ?>">
                    <?php if ($evaluation_a_modifier): ?>
                        <input type="hidden" name="id" value="<?= $evaluation_a_modifier['id_evaluation'] ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label>Étudiant </label>
                        <select class="form-select" name="id_etudiant" required>
                            <option value=""> Choisir un étudiant </option>
                            <?php foreach ($etudiants as $et): ?>
                                <option value="<?= $et['id_etudiant'] ?>" 
                                    <?= $evaluation_a_modifier && $evaluation_a_modifier['id_etudiant'] == $et['id_etudiant'] ? 'selected' : '' ?>>
                                    <?= $et['matricule'] ?> - <?= $et['prenom'] ?> <?= $et['nom'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Module </label>
                        <select class="form-select" name="id_module" required>
                            <option value="">Choisir un module </option>
                            <?php foreach ($modules as $mod): ?>
                                <option value="<?= $mod['id_module'] ?>" 
                                    <?= $evaluation_a_modifier && $evaluation_a_modifier['id_module'] == $mod['id_module'] ? 'selected' : '' ?>>
                                    <?= $mod['code_module'] ?> - <?= $mod['nom_module'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Type </label>
                        <select class="form-select" name="type_evaluation" required>
                            <option value=""></option>
                            <option value="Devoir" <?= $evaluation_a_modifier && $evaluation_a_modifier['type_evaluation']=='Devoir' ? 'selected' : '' ?>>Devoir</option>
                            <option value="Examen" <?= $evaluation_a_modifier && $evaluation_a_modifier['type_evaluation']=='Examen' ? 'selected' : '' ?>>Examen</option>
                            <option value="TP" <?= $evaluation_a_modifier && $evaluation_a_modifier['type_evaluation']=='TP' ? 'selected' : '' ?>>TP</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Note (sur 20) </label>
                        <input type="number" class="form-control" name="note" required
                               min="0" max="20" step="0.25"
                               value="<?= $evaluation_a_modifier['note'] ?? '' ?>">
                    </div>

                    <button type="submit" class="btn btn-success w-100" name="ajoutEvaluation">
                        <?= $evaluation_a_modifier ? " Modifier" : " Ajouter" ?>
                    </button>
                    
                    <?php if ($evaluation_a_modifier): ?>
                        <a href="index.php?page=indexEval" class="btn btn-secondary w-100 mt-2">Annuler</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <!-- LISTE -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5>Liste des Notes (<?= count($evaluations) ?>)</h5>
            </div>
            <div class="card-body">
                <?php if (count($evaluations) > 0): ?>
                    <table class="table table-striped table-bordered table-sm">
                        <thead class="table-dark">
                            <tr>
                                <th>Étudiant</th>
                                <th>Module</th>
                                <th>Type</th>
                                <th>Note</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($evaluations as $ev): ?>
                                <?php 
                                    $badge = 'secondary';
                                    if ($ev['note'] >= 10) $badge = 'success';
                                    elseif ($ev['note'] >= 5) $badge = 'warning';
                                    else $badge = 'danger';
                                ?>
                                <tr>
                                    <td><small><strong><?= htmlspecialchars($ev['prenom'] . ' ' . $ev['nom']) ?></strong></small></td>
                                    <td><small><?= htmlspecialchars($ev['nom_module']) ?></small></td>
                                    <td>
                                        <?php if ($ev['type_evaluation'] == 'Devoir'): ?>
                                            <span class="badge bg-info">Devoir</span>
                                        <?php elseif ($ev['type_evaluation'] == 'Examen'): ?>
                                            <span class="badge bg-primary">Examen</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">TP</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="badge bg-<?= $badge ?>"><?= number_format($ev['note'],2) ?>/20</span></td>
                                    <td>
                                        <a href="index.php?page=indexEval&idEvaluationModif=<?= $ev['id_evaluation'] ?>"
                                           class="btn btn-sm btn-warning">Modifier</a>
                                        <a href="Traitement/action.php?idEvaluationSup=<?= $ev['id_evaluation'] ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Supprimer cette note ?')">Supprimer</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="alert alert-info">Aucune note enregistrée.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>