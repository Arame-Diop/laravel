<div class="container">
    <h2>Liste des Etudiants</h2>
    <a href="?action=addEtudiant" class="btn btn-success">Ajouter</a>
    <br>
    <table class="table table-striped mt-5">
        <thead>
            <tr>
                <th>Id</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>email</th> 
                <th>Filière</th>
                <th>Action(s)</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($etudiants as $a) { ?>
            <tr>
                <td><?= htmlspecialchars($a['id']) ?></td>
                <td><?= htmlspecialchars($a['nom']) ?></td>
                <td><?= htmlspecialchars($a['prenom']) ?></td>
                <td><?= htmlspecialchars($a['email']) ?></td>
                <td><?= htmlspecialchars($a['filiere']) ?></td>
                <td>
                    <div class="action-buttons">
                        <a href="?action=editEtudiant&id=<?= $a['id'] ?>" 
                           class="btn btn-primary">
                           Modifier
                        </a>
                        <a href="?action=deleteEtudiant&id=<?= $a['id'] ?>" 
                           class="btn btn-danger" 
                           <!-- onclick="return confirm('Voulez-vous vraiment supprimer cet étudiant ?');"> 
                           Supprimer
                        </a>
                    </div>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>
