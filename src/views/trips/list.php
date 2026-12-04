<?php ob_start() ?>

<h1>Tous les voyages</h1>

<input id="user" type="text" name="" id="">
<small id="userError"></small>

<?php
render('layout', true, [
	'title' => 'Liste des voyages',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>
