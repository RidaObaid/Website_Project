<?php
	header('Content-Type: application/xhtml+xml');
	echo '<?xml version="1.0" encoding="UTF-8" standalone="no" ?>';

	// Server-side form processing
	$errorMsg = '';
	$successMsg = '';

	if ($_SERVER["REQUEST_METHOD"] === "POST") {
		$conn = new mysqli("sql312.infinityfree.com", "if0_38785349", "0k4yBr0W0rk", "if0_38785349_CPCS403FP"); 

		if ($conn->connect_error) {
			$errorMsg = "Connection failed: " . $conn->connect_error;
		} else {
			// Sanitize input
			$email = $_POST["email"];
			$firstName = $_POST["fName"];
			$middleName = $_POST["mName"];
			$lastName = $_POST["lName"];
			$age = intval($_POST["age"]);
			$zodiacSign = $_POST["zodiacSign"];
			$favStar = $_POST["favStar"];
			$gender = $_POST["gender"];
			$rating = intval($_POST["rate"]);
			$city = $_POST["city"];
			$textFeedback = $_POST["txtArea"];

			// Handle checkboxes
			$favConst = implode(",", array_keys(array_filter($_POST, function($k) {
				return in_array($k, ["aries", "capricornus", "centaurus", "cygnus", "leo", "octans", "ophiuchus", "orion", "pavo", "scorpio"]);
			}, ARRAY_FILTER_USE_KEY)));

			$favMyth = implode(",", array_keys(array_filter($_POST, function($k) {
				return in_array($k, ["greek", "norse", "celtic", "chinese", "egyptian", "hindu"]);
			}, ARRAY_FILTER_USE_KEY)));

			// Check for existing email using prepared statement
			$stmt = $conn->prepare("SELECT email FROM feedback WHERE email = ?");
			$stmt->bind_param("s", $email);
			$stmt->execute();
			$stmt->store_result();

			if ($stmt->num_rows > 0) {
				$errorMsg = "An entry with this email already exists.";
			} else {
				$stmt->close(); // Close SELECT stmt

				// Prepare INSERT statement
				$insert = $conn->prepare("INSERT INTO feedback 
					(email, firstName, middleName, lastName, age, zodiacSign, favStar, gender, rating, favConst, favMyth, City, textFeedback)
					VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

				$insert->bind_param("ssssisssissss", $email, $firstName, $middleName, $lastName, $age, $zodiacSign, $favStar, $gender, $rating, $favConst, $favMyth, $city, $textFeedback);

				if ($insert->execute()) {
					$successMsg = "Feedback submitted successfully!";
				} else {
					$errorMsg = "Error: " . $insert->error;
				}
				$insert->close();
			}
			$conn->close();
		}
	}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

	<head>
		<title>Feedback</title>
		<meta http-equiv="Content-Type" content="application/xhtml+xml; charset=UTF-8" />
		<link rel="stylesheet" type="text/css" href="../StyleSheet.css" />
		<script type="text/javascript" src="../Extras/FeedbackValidation.js"></script>
	</head>
	<body>
		<?php include '../Includes/Header.php';?>
		
		<?php include '../Includes/Links.php';?>
		<div id="feedback" class="page-wraper">
			<h2 class="page-title">Feedback</h2>
			<div id="errorMessages" style="color: red;"><?php echo $errorMsg; ?></div>
			<div id="successMessage" style="color: green;"><?php echo $successMsg; ?></div>
			<form name="feedbackForm" id="feedbackForm" method="post" action="#">
				<fieldset id="contactInfo">
					<legend>Contact Information</legend>

					<label>
						Email<span style="color: red">*</span>
						<input type="text" id="email" name="email" required="required"/>
					</label>
					<label>
						First Name<span style="color: red">*</span>
						<input type="text" id="fName" name="fName" required="required"/>
					</label>
					<label>
						Middle Name
						<input type="text" id="mName" name="mName" />
					</label>
					<label>
						Last Name<span style="color: red">*</span>
						<input type="text" id="lName" name="lName" required="required"/>
					</label>
					<label>
						Age<span style="color: red">*</span>
						<input type="number" id="age" name="age" required="required"/>
					</label>

					<label for="city">Your City<span style="color: red">*</span></label>
					<select id="city" name="city" size="5" required="required">
					<option value="" disabled="disabled" selected="selected">--Select your city--</option>
						<option value="jed">Jeddah</option>
						<option value="riy">Riyadh</option>
						<option value="mak">Makkah</option>
						<option value="med">Medina</option>
						<option value="dam">Dammam</option>
						<option value="sul">Sultanah</option>
						<option value="bur">Buraidah</option>
						<option value="tai">Taif</option>
						<option value="tab">Tabuk</option>
						<option value="hai">Hail</option>
					</select>

				</fieldset>
				<fieldset id="about">
					<legend>About you</legend>

					
						<legend>Gender<span style="color: red">*</span></legend>
						<label>
							Male
							<input type="radio" name="gender" id="male" value="M" required="required"/>
						</label>
						<label>
							Female
							<input type="radio" name="gender" id="female" value="F" required="required"/>
						</label>
					

					<label>
						Favorite Star
						<input type="text" id="favStar" name="favStar"/>
					</label>

					
						<legend> Favorite Constellation </legend>
						<label>
							<input type="checkbox" id="aries" name="aries"/>
							Areis Constellation
						</label>
						<label>
							<input type="checkbox" id="capricornus" name="capricornus"/>
							Capricornus Constellation
						</label>
						<label>
							<input type="checkbox" id="centaurus" name="centaurus"/>
							Centaurus Constellation
						</label>
						<label>
							<input type="checkbox" id="cygnus" name="cygnus"/>
							Cygnus Constellation
						</label>
						<label>
							<input type="checkbox" id="leo" name="leo"/>
							Leo Constellation
						</label>
						<label>
							<input type="checkbox" id="octans" name="octans"/>
							Octans Constellation
						</label>
						<label>
							<input type="checkbox" id="ophiuchus" name="ophiuchus"/>
							Ophiuchus Constellation
						</label>
						<label>
							<input type="checkbox" id="orion" name="orion"/>
							Orion Constellation
						</label>
						<label>
							<input type="checkbox" id="pavo" name="pavo"/>
							Pavo Constellation
						</label>
						<label>
							<input type="checkbox" id="scorpio" name="scorpio"/>
							Scorpio Constellation
						</label>
					

					
						<legend>Favorite Mythology</legend>
						<label>
							<input type="checkbox" id="greek" name="greek" />
							Greek Mythology
						</label>
						<label>
							<input type="checkbox" id="norse" name="norse" />
							Norse Mythology
						</label>
						<label>
							<input type="checkbox" id="celtic" name="celtic" />
							Celtic Mythology
						</label>
						<label>
							<input type="checkbox" id="chinese" name="chinese" />
							Chinese Mythology
						</label>
						<label>
							<input type="checkbox" id="egyptian" name="egyptian" />
							Egyptian Mythology
						</label>
						<label>
							<input type="checkbox" id="hindu" name="hindu" />
							Hindu Mythology
						</label>
					

					
						<legend>Rate the Website</legend>
						<label>
							Very Bad
							<input type="radio" name="rate" id="rate1" value="1"/>
						</label>
						<input type="radio" name="rate" id="rate2" value="2"/>
						<input type="radio" name="rate" id="rate3" value="3"/>
						<input type="radio" name="rate" id="rate4" value="4"/>
						<label>
							Very Good
							<input type="radio" name="rate" id="rate5" value="5"/>
						</label>
					
					<label for="zodiacSign">Your Zodiac Sign</label>
					<select id="zodiacSign" name="zodiacSign" size="6">
						<option value="ari">Aries</option>
						<option value="tau">Taurus</option>
						<option value="gem">Gemini</option>
						<option value="can">Cancer</option>
						<option value="leo">Leo</option>
						<option value="vir">Virgo</option>
						<option value="lib">Libra</option>
						<option value="sco">Scorpio</option>
						<option value="sag">Sagittarius</option>
						<option value="cap">Capricorn</option>
						<option value="aqu">Aquarius</option>
						<option value="pis">Pisces</option>
					</select>
				</fieldset>
				<fieldset id="textFeedback">
					<legend>Feedback</legend><span style="color: red">*</span>
					<textarea name="txtArea" id="txtArea" rows="6" cols="75" placeholder="Type your feedback here..." required="required"></textarea>
				</fieldset>
				
				<input type="submit" value="Submit Feedback"/>
				<input type="reset" value="Cancel"/>
			</form>
		</div>
		<hr/>
		<?php include '../Includes/Footer.php';?>
	</body>
</html>