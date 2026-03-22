<?php
	header('Content-Type: application/xhtml+xml');
	echo '<?xml version="1.0" encoding="UTF-8" standalone="no" ?>';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

	<head>
		<title>Picture Gallery</title>
		<meta http-equiv="Content-Type" content="application/xhtml+xml; charset=UTF-8" />
		<link rel="stylesheet" type="text/css" href="../StyleSheet.css" />
		<script type="text/javascript">
			function changeImage(newSrc) {
				document.getElementById('mainImage').setAttribute('src', newSrc);
			}
		</script>
	</head>
	<body>
		<?php include '../Includes/Header.php';?>
		
		<?php include '../Includes/Links.php';?>
		
		<div id="gallery" class="page-wraper">
			<h2 class="page-title">Constellation Gallery</h2>
			<!-- Main Image -->
			<img id="mainImage" src="../Images/Gallery/AriesCons.jpg" alt="Main constellation" width="500" height="300"/>
			
			<!-- Thumbnails -->
			 <div id="thumbnails">
			 <a href="#" onclick="changeImage('../Images/Gallery/AriesCons.jpg'); return false;">
				<img src="../Images/Gallery/Thumbnails/AriesThumb.jpg" alt="Aries constellation thumbnail" width="100" height="60" />
			</a>
			<a href="#" onclick="changeImage('../Images/Gallery/CapricornusCons.jpg'); return false;">
				<img src="../Images/Gallery/Thumbnails/CapricornusThumb.jpg" alt="Capricornus constellation thumbnail" width="100" height="60" />
			</a>
			<a href="#" onclick="changeImage('../Images/Gallery/centaurusCons.jpg'); return false;">
				<img src="../Images/Gallery/Thumbnails/centaurusThumb.jpg" alt="Centaurus constellation thumbnail" width="100" height="60" />
			</a>
			<a href="#" onclick="changeImage('../Images/Gallery/cygnusCons.jpg'); return false;">
				<img src="../Images/Gallery/Thumbnails/cygnusThumb.jpg" alt="Cygnus constellation thumbnail" width="100" height="60" />
			</a>
			<a href="#" onclick="changeImage('../Images/Gallery/LeoCons.jpg'); return false;">
				<img src="../Images/Gallery/Thumbnails/LeoThumb.jpg" alt="Leo constellation thumbnail" width="100" height="60" />
			</a>
			<a href="#" onclick="changeImage('../Images/Gallery/OctansCons.jpg'); return false;">
				<img src="../Images/Gallery/Thumbnails/OctansThumb.jpg" alt="Octans constellation thumbnail" width="100" height="60" />
			</a>
			<a href="#" onclick="changeImage('../Images/Gallery/OphiuchusCons.jpg'); return false;">
				<img src="../Images/Gallery/Thumbnails/OphiuchusThumb.jpg" alt="Ophiuchus constellation thumbnail" width="100" height="60" />
			</a>
			<a href="#" onclick="changeImage('../Images/Gallery/OrionCons.jpg'); return false;">
				<img src="../Images/Gallery/Thumbnails/OrionThumb.jpg" alt="Orion constellation thumbnail" width="100" height="60" />
			</a>
			<a href="#" onclick="changeImage('../Images/Gallery/PavoCons.jpg'); return false;">
				<img src="../Images/Gallery/Thumbnails/PavoThumb.jpg" alt="Pavo constellation thumbnail" width="100" height="60" />
			</a>
			<a href="#" onclick="changeImage('../Images/Gallery/scorpioCons.jpg'); return false;">
				<img src="../Images/Gallery/Thumbnails/scorpioThumb.jpg" alt="Scorpio constellation thumbnail" width="100" height="60" />
			</a>
			</div>
		</div>

		<?php include '../Includes/Footer.php';?>
	</body>
</html>