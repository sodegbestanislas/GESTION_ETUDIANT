<?php
include 'db.php';

$id = $_GET['id'];

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $filiere_id = $_POST['filiere_id'];

    $sql = "UPDATE etudiants 
            SET nom=?, prenom=?, filiere_id=? 
            WHERE id=?";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $prenom, $filiere_id, $id]);

    header("Location: index.php");
}

$etudiant = $pdo->query("SELECT * FROM etudiants WHERE id=$id")->fetch();
$filieres = $pdo->query("SELECT * FROM filieres");
?>

<form method="POST">
    <input type="text" name="nom" value="<?= $etudiant['nom'] ?>">
    <input type="text" name="prenom" value="<?= $etudiant['prenom'] ?>">

    <select name="filiere_id">
        <?php foreach($filieres as $f){ ?>
            <option value="<?= $f['id'] ?>" 
            <?= ($f['id'] == $etudiant['filiere_id']) ? 'selected' : '' ?>>
                <?= $f['nom'] ?>
            </option>
        <?php } ?>
    </select>

    <button>Modifier</button>
</form>