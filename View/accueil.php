<?php
ob_start();
?>

<div class="field">
    <label>Identifiant</label>
    <input id="ilog" name="login" type="text" placeholder="Votre identifiant">
</div>
<div class="field">
    <label>Mot de passe</label>
    <input id="ipass" name="pass" type="password" placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;">
</div>
<div class="btn-row">
    <button id="ibc" class="btn btn-primary">Connexion</button>
    <button type="reset" class="btn btn-secondary">Annuler</button>
</div>
<div id="imsg"></div>

<?php
if(!empty($messagerr)) echo $messagerr;
$content = ob_get_clean();
$titre   = 'Authentification';
require 'template.php';
?>
