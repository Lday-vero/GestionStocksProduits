
<?php
	$id='' ; $label='';
	$db=new PDO('mysql:host=127.0.0.1;dbname=essai', 'root', '');
	if(isset($_POST['btn'])&& $_POST['btn']=='add'){
		$db->query(' INSERT INTO filere(filere_id,filere_label) VALUES("'.$_POST[' id'].'", "'.$_POST[' label'].'")');
	}
	else(isset($_POST['btn'])&& $_POST['btn']=='update')
		if(isset($_POST['id']) && $_POST['btn']!=''){
			$id=(int)$_POST['id'];
			$label=(var)$_POST['label'];
		$db->query('UPDATE filiere(filere_id,filere_label) VALUES("'.$_POST[' id'].'", "'.$_POST[' label'].'")');
		}
	if(isset($_GET['task']) && $_GET['task']=="modif"){
		$tab=explode(';', $_GET['param']);
		$id=$tab[0]; $label=$tab[1];
	}
	elseif(isset($_GET['task']) && $_GET['task']=="supp"){
		$db->query('DELETE FROM filere WHERE filiere_id="'.$_GET['id'].'"');
?>
<form method="POST" action="test.php"/>
	<input type ="hidden" name ="id"  value="<?$filiere_id ;?>" /><br><br>
	<input type ="text" name ="Label"   placeholder ="Libelle"/>
	<select name = "param"/>
	<option> Parametre </option>
	<option> Filere </option>
	<option> Niveau </option>
	</select><br>
	<input type ="submit" name ="btn" value ="add"/>
	<input type ="submit" name ="btn" value ="update"/>
<form/>
<?php
	echo '<table border="1">';
	$req=$db->query('SELECT*FROM filiere');
	while($dt=$req->fetch()){
		$data=$dt['id'].';'.$dt['label'].';
		echo '<tr>';
		echo '<td><a href="essai.php?task=modif&param='.$data.'">modifier</a></td>';
		echo '<td><a href="essai.php?task=supp&param='.$data.'">supprimer</a></td>';
		echo '<td>'.$dt['id'].'</td>';
		echo '<td>'.$dt['label'].'</td>';
		echo '</tr>';
	}
	echo '</table>';
?>