<?php
ob_start();
?>

<p style="font-size:0.95rem;color:#6b6d72;">La page demandée est introuvable.</p>

<?php
$content = ob_get_clean();
$titre   = 'Page introuvable — 404';
require 'template.php';
?>
