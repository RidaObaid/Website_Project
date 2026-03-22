<?php
	header('Content-Type: application/xhtml+xml');
	echo '<?xml version="1.0" encoding="UTF-8" standalone="no" ?>';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

	<head>
		<title>Blog</title>
		<meta http-equiv="Content-Type" content="application/xhtml+xml; charset=UTF-8" />
		<link rel="stylesheet" type="text/css" href="../StyleSheet.css" />
	</head>
	<body>
		<?php include '../Includes/Header.php';?>
		<hr/>
		<?php include '../Includes/Links.php';?>
		<div id="content" class="page-wraper">
		<h2 class="page-title">Visit My Constellation Blog</h2>
			<p>I've created a dedicated blog to discuss constellations and astronomy in more detail. Click the link below to read my posts!</p>
			<p><a href="http://blog.grs-kb.com">Go to Blog</a></p>
		</div>
		<hr/>
		<?php include '../Includes/Footer.php';?>
	</body>
</html>