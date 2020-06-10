<?php
define('ROOT', $_SERVER['DOCUMENT_ROOT']);
require_once (ROOT.'/includes/configs.php'); 

$Title = 'Special Offer';
$Body = 'funnel presell';
require_once(ROOT.'/themes/'.THEME.'/head.php');
require_once(ROOT.'/themes/'.THEME.'/header.php');
?>

<div class="container presell-content">
    <?php require_once(ROOT."/pages_presells/" . $File . ".php");?>
</div><!-- /.container -->

<?php require_once(ROOT.'/themes/'.THEME.'/footer.php'); ?>

</body>
</html>
