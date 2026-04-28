<?php
include("../config/config.php");
include("../includes/header.php");

$id = $_GET['id'];
$sql = "SELECT * FROM eleves WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>
<div class="container">

<h2>Détails de l'élève</h2>
<img src="../uploads/<?php echo $row['photo']; ?>" width="50">

<p><strong>Nom:</strong> <?php echo $row['nom']; ?></p>
<p><strong>Prénom:</strong> <?php echo $row['prenom']; ?></p>
<p><strong>Sexe:</strong> <?php echo $row['sexe']; ?></p>
<p><strong>Date de naissance:</strong> <?php echo $row['date_naissance']; ?></p>
<p><strong>Lieu de naissance:</strong> <?php echo $row['lieu_naissance']; ?></p>
<p><strong>Adresse:</strong> <?php echo $row['adresse']; ?></p>
<p><strong>Matricule:</strong> <?php echo $row['matricule']; ?></p>
<p><strong>Classe:</strong> <?php echo $row['classe']; ?></p>
<p><strong>Téléphone:</strong> <?php echo $row['telephone']; ?></p>
<p><strong>Email:</strong> <?php echo $row['email']; ?></p>

<br>
<a href="pages/liste.php">Retour à la liste</a>

</div>
<?php include("../includes/footer.php"); ?>
