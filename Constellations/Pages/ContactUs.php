<?php
	header('Content-Type: application/xhtml+xml');
	echo '<?xml version="1.0" encoding="UTF-8" standalone="no" ?>';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

	<head>
		<title>Contact Us</title>
		<meta http-equiv="Content-Type" content="application/xhtml+xml; charset=UTF-8" />
		<link rel="stylesheet" type="text/css" href="../StyleSheet.css" />
	</head>
	<body>
		<?php include '../Includes/Header.php';?>
		
		<?php include '../Includes/Links.php';?>
		<div id="contactus" class="page-wraper">
			<h2 class="page-title">Contact Us</h2>
			<p id="email"></p>
		</div>
		<hr/>
		<?php include '../Includes/Footer.php';?>

		<script src="../Extras/Email.js" type="text/javascript"></script>
		<script type="text/javascript">
			window.onload = function() {
				document.getElementById("email").innerHTML = showEm("diaborr", "as.ude.uak.uts");
			};
		</script>
	</body>
</html>