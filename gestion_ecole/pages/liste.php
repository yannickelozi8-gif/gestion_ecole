<?php
include("../config/config.php");
include("../includes/header.php");

$sql="SELECT * FROM eleves";
$result=$conn->query($sql);
?>

<div class="container">

<h2>Liste des élèves</h2>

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
<img src="../uploads/<?php echo $row['photo']; ?>" width="50">
</td>

<td>
<?php echo $row['nom']; ?> 
</td>

<td>
<?php echo $row['prenom']; ?> 
</td>

<td>
<?php echo $row['classe']; ?> 
</td>

<td>
<a href="details.php?id=<?php echo $row['id']; ?>">Voir</a>
<a href="modifier.php?id=<?php echo $row['id']; ?>">Modifier</a>
<a href="../traitements/supprimer.php?id=<?php echo $row['id']; ?>">Supprimer</a>
</td>

</tr>

<?php } ?>

</table>

</div>

<?php include("../includes/footer.php"); ?>
