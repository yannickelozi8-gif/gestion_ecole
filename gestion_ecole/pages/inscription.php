<?php include("../includes/header.php"); ?>
<div class="container">
	 <h2>Formulaire d inscription</h2>
	 <form action="../traitements/ajouter.php"method="POST"enctype="multipart/form-data">
	 	<label>Nom</label>
	 	<input type="text" name="nom"required>
	 	<label>Prenom</label>
	 	<input type="text" name="prenom" required>
	 	<label>Sexe</label>
	 	<select name="sexe">
	 		<option value="masculin">masculin</option>
	 		<option value="feminin">feminin</option>
	 	</select>
	 		<label>Date de naissance</label>
	 		<input type="date" name="date_naissance" required>
	 		<label>Lieu de naissance</label>
	 		<input type="text" name="lieu_naissance">
	 		<label>Adresse</label>
	 		<input type="adresse" name="adresse" required>
	 		<label>Classe</label>
	 		<input type="text" name="classe">
	 		<label>Matricule</label>
	 		<input type="matricule" name="matricule">
	 		<label>Telephone</label>
	 		<input type="text" name="telephone">
	 		<label>Email</label>
	 		<input type="email" name="email">
	 		<label>Photo</label>
	 		<input type="file" name="photo">
	 		<button type="submit">enregistrer</button>
	 </form>
</div>
<?php include("../includes/footer.php");?>