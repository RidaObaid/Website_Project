<?php
	header('Content-Type: application/xhtml+xml');
	echo '<?xml version="1.0" encoding="UTF-8" standalone="no" ?>';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
	"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title>Constellation Video</title>
	<meta http-equiv="Content-Type" content="application/xhtml+xml; charset=UTF-8" />
	<link rel="stylesheet" type="text/css" href="../StyleSheet.css" />
	
</head>
<body>
	<?php include '../Includes/Header.php'; ?>
	
	<?php include '../Includes/Links.php'; ?>

	<div id="video-section" class="page-wraper">
		<h2 class="page-title">Exploring the Stars: A Constellation Journey</h2>
		<iframe 
			src="https://www.youtube.com/embed/XUbG8jboh4M"
			title="Constellation Documentary"
			allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
			allowfullscreen="allowfullscreen">
		</iframe>
		<p class="video-caption">A short video on how to orient and familiarize yourself looking up at the starry night sky.</p>
	</div>

	<hr />
	<?php include '../Includes/Footer.php'; ?>
</body>
</html>
