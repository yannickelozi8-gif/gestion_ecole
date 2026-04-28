<?php
include("../config/config.php");
include("../includes/header.php");
$motcle="";

if(isset ($_GET['search'])) {
	$motcle=$_GET['motcle'];
	$sql="SELECT * FROM eleves
	WHERE nom LIKE '%$motcle%'
	OR prenom LIKE '%$motcle%'
	OR classe LIKE '%$motcle%'
	OR matricule LIKE '%$motcle%'";
} else {
	$sql="SELECT * FROM eleves";
}

$result=$conn->query($sql);
?>

<div class="container">
<h2>Recherche des élèves</h2>
<form method="GET">
	<input type="text" name="motcle" placeholder="Recherche un élève..."
	value="<?php echo $motcle; ?>">

	<button type="submit" name="search">Rechercher</button>
</form>
<br>
<table>
	<tr>
	<th>Photo</th>
	<th>Nom</th>
	<th>Prénom</th>
	<th>Classe</th>
	<th>Actions</th>
</tr>
<?php while ($row=$result->fetch_assoc()) { ?>
<tr>
<td>
<img src="../uploads/<?php echo $row ['photo']; ?>" width="50">
</td>
<td><?php echo $row['nom']; ?></td>
<td><?php echo $row['prenom']; ?></td>
<td><?php echo $row['classe']; ?></td>
<td>
<a href="details.php?id=<?php echo $row['id']; ?>">Voir</a>
<a href="modifier.php?id=<?php echo $row['id']; ?>">Modifier</a>
<a href="../traitements/supprimer.php?id=<?php echo $row['id']; ?>">Supprimer</a>
</td>
</td>
</tr>
<?php } ?>
</table>
</div>
<?php include("../includes/footer.php"); ?>

</table>
