<?php   
	$name=''; $phone=''; $mail='';
	$db=new PDO('mysql:host=127.0.0.1;dbname=essai', 'root', '');
	if(isset($_POST['btn']) && $_POST['btn']=='add'){
		$db->query('INSERT INTO produit(,phone,mail) VALUES("'.$_POST['name'].'", "'.$_POST['phone'].'", "'.$_POST['mail'].'")');
	}
	if(isset($_GET['task']) && $_GET['task']=="modif"){
		$tab=explode(';', $_GET['content']);
		$name=$tab[1]; $phone=$tab[2]; $mail=$tab[3];
	}	
?>
<form method="POST" action="essai.php">
	<input type="text" name="name" placeholder="name" value="<?=$name ?>" /><br />
	<input type="tel" name="phone" placeholder="phone"  value="<?=$phone ?>" />
	<input type="email" name="mail" placeholder="mail" value="<?=$mail ?>" /><br />
	<input type="submit" name="btn" value="add" />
	<input type="submit" name="btn" value="update" />
</form>
<?php
	echo '<table border="1">';
	$req=$db->query('SELECT*FROM user');
	while($dt=$req->fetch()){
		$data=$dt['id'].';'.$dt['name'].';'.$dt['phone'].';'.$dt['mail'];
		echo '<tr>';
		echo '<td><a href="essai.php?task=modif&content='.$data.'">modifier</a></td>';
		echo '<td><a href="essai.php?task=supp&content='.$data.'">supprimer</a></td>';
		echo '<td>'.$dt['name'].'</td>';
		echo '<td>'.$dt['phone'].'</td>';
		echo '<td>'.$dt['mail'].'</td>';

		echo '</tr>';
	}
	echo '</table>';
?>