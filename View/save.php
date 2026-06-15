<?php
ob_start();
?>

<form action="<?= URL ?>save/add" method="POST" enctype="multipart/form-data">
    <div class="field">
        <label>Nom</label>
        <input name="nom" type="text" placeholder="Dupont">
    </div>
    <div class="field">
        <label>Prénom</label>
        <input name="prenom" type="text" placeholder="Marie">
    </div>
    <div class="field">
        <label>Ville</label>
        <input name="ville" type="text" placeholder="Casablanca">
    </div>
    <div class="field">
        <label>Photo</label>
        <input name="photo" type="file">
    </div>
    <div class="btn-row">
        <input type="submit" class="btn btn-primary" value="Enregistrer">
        <button type="reset" class="btn btn-secondary">Annuler</button>
    </div>
</form>
<div id="imsg"></div>

<?php
if(!empty($messageadd)) echo $messageadd;
$content = ob_get_clean();
$titre   = "Formulaire d'inscription";
require 'template.php';
?>
