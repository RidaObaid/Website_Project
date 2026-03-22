<?php
	header('Content-Type: application/xhtml+xml');
	echo '<?xml version="1.0" encoding="UTF-8" standalone="no" ?>';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

	<head>
		<title>Database</title>
		<meta http-equiv="Content-Type" content="application/xhtml+xml; charset=UTF-8" />
		<link rel="stylesheet" type="text/css" href="../StyleSheet.css" />
	</head>
	<body>
		<?php include '../Includes/Header.php';?>
		
		<?php include '../Includes/Links.php';?>
		<div id="database" class="page-wraper">
			<h2 class="page-title">Constellation Information</h2>
			<ul>
				<?php
					//Database connection
					$conn = new mysqli("sql312.infinityfree.com", "if0_38785349", "0k4yBr0W0rk", "if0_38785349_CPCS403FP");
					
					//Check Connection
					if ($conn->connect_error) {
						die("<li>Connection failed: " . $conn->connect_error . "</li>");
					}

					// SQL query to fetch data
					$sql = "SELECT * FROM Constellations";
					$result = $conn->query($sql);
					$mythSql = "SELECT * FROM Mythologies";
					$mythResult = $conn->query($mythSql);

					if($result->num_rows > 0 && $result->num_rows == $mythResult->num_rows) {
						//Output each row
						$mythRow = $mythResult->fetch_assoc();
						while ($row = $result->fetch_assoc()) {
							echo "<li><strong>" . htmlspecialchars($row["Name"]) . "</strong> - "
							. htmlspecialchars($row["Location"]) . " - Stars: "
							. htmlspecialchars($row["StarCount"]) . " - "
							. htmlspecialchars($mythRow["Pantheon"]) . " - "
							. htmlspecialchars($mythRow["Resemble"]) . " - is a Zodiac Sign: "
							. htmlspecialchars($mythRow["IsZodiac"]) . "</li>";
							$mythRow = $mythResult->fetch_assoc();
						}
					}
					else {
						echo "<li>No tables found, or row count mismatch!</li>";
					}
					?>
			</ul>
		</div>
		<hr/>
		<?php include '../Includes/Footer.php';?>
	</body>
</html>