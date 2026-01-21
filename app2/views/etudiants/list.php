<div class="container mt-4">
    <h2>Liste des Etudiants</h2>
    <a href="?action=addEtudiant" class="btn btn-success mb-3">Ajouter</a>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Id</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Filière</th>
                <th>Action(s)</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($etudiants)): ?>
                <?php foreach($etudiants as $e): ?>
                    <tr>
                        <td><?= htmlspecialchars($e['id']) ?></td>
                        <td><?= htmlspecialchars($e['nom']) ?></td>
                        <td><?= htmlspecialchars($e['prenom']) ?></td>
                        <td><?= htmlspecialchars($e['email']) ?></td>
                        <td><?= htmlspecialchars($e['filiere']) ?></td>
                        <td>
                            <a href="?action=editEtudiant&id=<?= $e['id'] ?>" class="btn btn-primary btn-sm">Modifier</a>
                            <a href="?action=deleteEtudiant&id=<?= $e['id'] ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Voulez-vous vraiment supprimer cet étudiant ?');">
                               Supprimer
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">Aucun étudiant trouvé.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
