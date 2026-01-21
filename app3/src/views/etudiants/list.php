<div class="container">


    <a href="?action=addEtudiant" class="btn btn-success">Add</a>
    <br>
    <table class="table table-striped mt-5">
        <tr>
            <td>Id</td>
            <td>Nom</td>
            <td>Prenom</td>
            <td>Email</td>
            <td>Filiere</td>
            <td>Action(s)</td>
        </tr>

        <?php foreach( $etudiants  as $e) { ?>
            <tr>
                <td><?= $e->getId()?></td>
                <td><?php echo $e->getNom() ?></td>
                <td><?php echo $e->getPrenom() ?></td>
                <td><?php echo $e->getEmail() ?></td>
                <td><?php echo $e->getFiliere() ?></td>
                <td>
                    <a href="?action=deleteEtudiant&id=<?= $e->getId() ?>" class="btn btn-danger">Supprimer</a>
                    <a href="?action=editEtudiant&id=<?= $e->getId() ?>" class="btn btn-primary">Modifier</a>

                </td>
            </tr>
        <?php } ?>
    </table>
</div>