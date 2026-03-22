console.log("Email.js loaded!");

function stringReverse(textString) {
	if (!textString)
		return '';
	var revString = '';
	for (var i = textString.length - 1; i >= 0; i--) {
		revString += textString.charAt(i);
	}
	return revString;
}

function showEm(userName, emServer) {
	var emLink = stringReverse(userName) + "@" + stringReverse(emServer);
	return '<a href="mailto:' + emLink + '">' + emLink + '</a>';
}