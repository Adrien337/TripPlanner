<?php ob_start() ?>

<h1>Acceuil</h1>

<form action="/list" method="post">
    <button type="submit">Trip list</button>
</form>

<?php
render('default', true, [
	'title' => 'Acceuil',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>
