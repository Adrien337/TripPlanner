<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document<?= isset($title) ? ' - TripPlanner' : '' ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
       	<?php if (!empty($css)) { ?>
		<link rel="stylesheet" href="assets/css/<?= $css ?>.css">
	<?php } ?>
</head>

<body>
	<main>
	    <?= require 'partials/header.php'; ?>
		<?= $content;?>
        <?= require 'partials/footer.php'; ?>

	</main>
</body>
    <script src="js/trip-form.js"></script>
</html>
