<!-- Message Board Project -->
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Message Board</title>
</head>
<body>
	<h1>Message Board</h1>
	<?php  
		if(!file_exists("messages.txt") || filesize("messages.txt") === 0){
			echo "<p>There are currently no messages posted.</p>";
		} else {
			$messageArray = file("messages.txt");
			echo "<table style='background-color: lightgray;' border='1' width='100%'>\n";
			$count = count($messageArray);
			for($i = 0; $i < $count; ++$i) {
				$CurrMsg = explode("~", $messageArray[$i]);
				echo "<tr>\n";
				echo "<th width='5%'>", ($i + 1), "</th>\n";
				echo "<td width='85%'><span style='font-weight: bold'>Subject:</span> ", htmlentities($CurrMsg[1]), "<br/>\n";
				echo "<span style='font-weight: bold'>Name:</span> ", htmlentities($CurrMsg[0]), "<br/>\n";
				echo "<span style='font-weight: bold; text-decoration: underline;'>Message:</span> ", htmlentities($CurrMsg[2]), "</td>\n";
				echo "</tr>\n";
			} // end of FOR loop
			echo "</table>\n";
		} // end of IF/ELSE
	?>
	<a href="messageBoard.php">Post New Message</a>
</body>
</html>