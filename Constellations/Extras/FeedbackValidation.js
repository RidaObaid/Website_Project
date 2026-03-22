function validateForm(event) {
	let errors = [];
	let email = document.getElementById("email").value.trim();
	let fName = document.getElementById("fName").value.trim();
	let lName = document.getElementById("lName").value.trim();
	let age = document.getElementById("age").value.trim();
	let city = document.getElementById("city").value;
	let gender = document.querySelector('input[name="gender"]:checked');
	let rating = document.querySelector('input[name="rate"]:checked');
	let feedback = document.getElementById("txtArea").value.trim();

	// Clear previous errors
	document.getElementById("errorMessages").innerHTML = "";

	// Email check
	if (email === "") errors.push("Email is required.");
	else if (!email.match(/^[^@\s]+@[^@\s]+\.[^@\s]+$/)) errors.push("Email is not valid.");

	// Name checks
	if (fName === "") errors.push("First Name is required.");
	if (lName === "") errors.push("Last Name is required.");

	// Age check
	if (age === "") errors.push("Age is required.");
	else if (isNaN(age)) errors.push("Age must be a number.");
	else if (parseInt(age) <= 0 || parseInt(age) >= 1000) errors.push("Age must be a positive number under 1000.");

	// City
	if (city === "") errors.push("City selection is required.");

	// Gender and Rating
	if (!gender) errors.push("Gender is required.");
	if (!rating) errors.push("Please rate the website.");

	// Feedback textarea
	if (feedback === "" || feedback === "Type your feedback here...") {
		errors.push("Please enter your feedback in the text area.");
	}

	// If errors exist, prevent form submission and show them
	if (errors.length > 0) {
		event.preventDefault();
		let ul = document.createElement("ul");
		for (let err of errors) {
			let li = document.createElement("li");
			li.textContent = err;
			ul.appendChild(li);
		}
		document.getElementById("errorMessages").appendChild(ul);
	}
}

window.onload = function () {
	document.getElementById("feedbackForm").addEventListener("submit", validateForm);
};
