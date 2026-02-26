<hr class="my-5">

<h2 class="text-center mb-4"> Association Modules Classes</h2>


<div class="row mb-4">
    <div class="col-md-6 mx-auto">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Assigner un module à une classe</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="Traitement/action.php">
                    
                    <div class="mb-3">
                        <label class="form-label">Classe </label>
                        <select class="form-select" name="id_classe" required>
                            <option value=""> Sélectionner une classe </option>
                            <?php foreach ($classes as $cl): ?>
                                <option value="<?= $cl['id_classe'] ?>">
                                    <?= htmlspecialchars($cl['nom_niveau'] . ' - ' . $cl['nom_classe']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Module </label>
                        <select class="form-select" name="id_module" required>
                            <option value=""> Sélectionner un module </option>
                            <?php foreach ($modules as $mod): ?>
                                <option value="<?= $mod['id_module'] ?>">
                                    <?= htmlspecialchars($mod['code_module'] . ' - ' . $mod['nom_module']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success w-100" name="ajoutModuleClasse">
                        Assigner le module
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>




<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"> Liste des Associations Modules Classes</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Niveau</th>
                                <th>Classe</th>
                                <th>Code Module</th>
                                <th>Nom Module</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            // Récupérer toutes les associations
                            global $pdo;
                            $stmt = $pdo->query("
                                SELECT 
                                    cm.id_classe,
                                    cm.id_module,
                                    n.nom_niveau,
                                    c.nom_classe,
                                    m.code_module,
                                    m.nom_module
                                FROM classe_module cm
                                INNER JOIN classes c ON cm.id_classe = c.id_classe
                                INNER JOIN niveaux n ON c.id_niveau = n.id_niveau
                                INNER JOIN modules m ON cm.id_module = m.id_module
                                ORDER BY n.nom_niveau, c.nom_classe, m.code_module
                            ");
                            $associations = $stmt->fetchAll();
                            ?>
                            
                            <?php if (count($associations) > 0): ?>
                                <?php foreach ($associations as $assoc): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($assoc['nom_niveau']) ?></td>
                                        <td><?= htmlspecialchars($assoc['nom_classe']) ?></td>
                                        <td><strong><?= htmlspecialchars($assoc['code_module']) ?></strong></td>
                                        <td><?= htmlspecialchars($assoc['nom_module']) ?></td>
                                        <td>
                                            <a href="Traitement/action.php?retirerModule=1&id_classe=<?= $assoc['id_classe'] ?>&id_module=<?= $assoc['id_module'] ?>"
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Retirer ce module de cette classe ?')">
                                                 Retirer
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">
                                        <div class="alert alert-info mb-0">
                                            Aucune association module-classe enregistrée.
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>