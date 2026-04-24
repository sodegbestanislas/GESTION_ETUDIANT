<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/script.js" defer></script>
</head>
<body>
<h1>Gestion des étudiants</h1><p class="subtitle">
    Ajoutez, modifiez et gérez facilement les étudiants de votre filière.
</p> <br>
<h2>Ajouter un étudiant</h2>

<form id="form" action="traitement.php" method="POST">
    <input type="text" name="nom" placeholder="Nom" required>
    <input type="text" name="prenom" placeholder="Prénom" required>

    <select name="filiere_id">
        <?php
        $filieres = $pdo->query("SELECT * FROM filieres");
        foreach($filieres as $f){
            echo "<option value='{$f['id']}'>{$f['nom']}</option>";
        }
        ?>
    </select>

    <button type="submit">Ajouter</button>
</form>

<h2>Liste des étudiants</h2>

<table>
<tr>
    <th>Nom</th>
    <th>Prénom</th>
    <th>Filière</th>
    <th>Actions</th>
</tr>

<?php
$sql = "SELECT e.*, f.nom as filiere 
        FROM etudiants e 
        JOIN filieres f ON e.filiere_id = f.id";

$etudiants = $pdo->query($sql);

foreach($etudiants as $e){
    echo "<tr>
        <td>{$e['nom']}</td>
        <td>{$e['prenom']}</td>
        <td>{$e['filiere']}</td>
        <td>
            <a href='update.php?id={$e['id']}'>Modifier</a>
            <a href='delete.php?id={$e['id']}' onclick='return confirmDelete()'>Supprimer</a>
        </td>
    </tr>";
}
?>

</table>
<footer>
    © 2026 - Gestion des étudiants | Projet académique
</footer>
</body>
</html>