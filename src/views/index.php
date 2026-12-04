<?php ob_start() ?>

<h1>Acceuil</h1>

<form action="trips/list.php" method="post">
    <button type="submit">Trip list</button> <small>MAIS POURQUOI LA PAGE S'AFFICHE PAS</small>
</form>

<?php
render('default', true, [
	'title' => 'Acceuil',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>
