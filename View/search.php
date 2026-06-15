<?php
ob_start();
?>

<div class="search-row">
    <div class="field">
        <label>Ville</label>
        <input id="iville" name="ville" type="text" placeholder="Ex: Rabat">
    </div>
    <div class="btn-row" style="margin:0">
        <button id="ibyville" class="btn btn-primary">Rechercher</button>
        <button id="iball" class="btn btn-secondary">Tous</button>
    </div>
</div>

<table id="iresall" class="data-table"></table>

<?php
$content = ob_get_clean();
$titre   = 'Liste des étudiants';
require 'template.php';
?>
