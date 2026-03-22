<?php
	header('Content-Type: application/xhtml+xml');
	echo '<?xml version="1.0" encoding="UTF-8" standalone="no" ?>';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
	"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title>Constellation Viewing Schedule</title>
	<meta http-equiv="Content-Type" content="application/xhtml+xml; charset=UTF-8" />
	<link rel="stylesheet" type="text/css" href="../StyleSheet.css" />
	<link rel="stylesheet" type="text/css" href="../Extras/Table.css" />
	<link rel="stylesheet" type="text/css" href="../Extras/print.css" media="print" />
</head>
<body>
	<?php include '../Includes/Header.php'; ?>
	
	<?php include '../Includes/Links.php'; ?>
	<div id="schedule">
		<h2 class="page-title">Weekly Stargazing Schedule</h2>
		<table>
			<caption>Night Sky Exploration - Viewing Schedule</caption>
			<thead>
				<tr>
					<th>Time</th>
					<th>Monday</th>
					<th>Tuesday</th>
					<th>Wednesday</th>
					<th>Thursday</th>
					<th>Friday</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td>8:00 PM</td>
					<td>Orion</td>
					<td rowspan="2">Leo</td>
					<td>Scorpio</td>
					<td>Pegasus</td>
					<td rowspan="3">Special: Milky Way Tour</td>
				</tr>
				<tr>
					<td>9:00 PM</td>
					<td>Cygnus</td>
					<td>Lyra</td>
					<td>Capricornus</td>
				</tr>
				<tr>
					<td>10:00 PM</td>
					<td colspan="2">Workshop: Mythology Behind the Stars</td>
					<td>Draco</td>
					<td>Ophiuchus</td>
				</tr>
				<tr>
					<td>11:00 PM</td>
					<td>Hydra</td>
					<td>Orion</td>
					<td colspan="2">Deep Sky Objects Session</td>
					<td>Sagittarius</td>
				</tr>
			</tbody>
		</table>
		<p style="text-align:center;">
			<button onclick="window.print()">Print Schedule</button>
		</p>
	</div>
	<hr/>
	<?php include '../Includes/Footer.php'; ?>
</body>
</html>
