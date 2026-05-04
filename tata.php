<?php
	$name="";$phone="";$mail="";

?>

<form method="POST"action="tata.php">
	<input type="text" name="name" value="<?=$name ?>" placeholder="name"/></br>
	<input type="tel" name="phone" value="<?=$phone ?>"placeholder="phone"/>
	<input type="email"name="mail"value="<?=$mail ?>"placeholder="mail"/></br>
<?php
	$btn=(!isset($_GET['task']))?'<input type="submit"name="btn"value="signup"/>':'<input type="submit"name="btn"value="modify"/></br></br>';
	echo $btn;
?>


<table border="	1">
		<tr>
			<td><a href="tata.php?task=modify&name=sylvie  ratta&phone=97111111&mail=sratta@tata.lan"> modifier</td>
			<td>supprimer</td>
			<td>Sylvie ratta</td>
			<td>97111111</td>
			<td>Sratta@tata.lan</td>
		</tr>
		<tr>
			<td>modifier</td>
			<td>supprimer</td>
			<td>lumari batama</td>
			<td>96777777</td>
			<td>Lbatiama@tata.lan</td>
		</tr>
</table>
</form>

			