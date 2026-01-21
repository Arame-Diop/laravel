<div class="container">
    
    <form action="?action=updateEtudiant" method="POST">
        <input type="text" name="id" value ="<?= $etudiant['id'] ?>" hidden>
        <label for="">nom</label>
        <input type="text" name="nom" class="form-control" value ="<?= $etudiant['nom'] ?> ">
        <label for="">prenom</label>
        <input type="text" name="prenom" class="form-control" value ="<?= $etudiant['prenom'] ?> ">
        <label for="">email</label>
        <input type="text" name="email" class="form-control" value ="<?= $etudiant['email'] ?> ">
        <label for="">filiere</label>
        <input type="text" name="filiere" class="form-control" value ="<?= $etudiant['filiere'] ?> ">
        <br>
        <button type="submit" class="btn btn-primary">mettre a jour</button>
    </form>
</div>