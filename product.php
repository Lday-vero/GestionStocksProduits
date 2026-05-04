<?php   
	$id=''; $label=''; $qt='';$price='';
	$db=new PDO('mysql:host=127.0.0.1;dbname=essai', 'root', '');
	if(isset($_POST['btn']) && $_POST['btn']=='add'){
		$db->query('INSERT INTO product(prod_label, prod_qt, prod_price) VALUES("'.$_POST['label'].'", "'.$_POST['quantity'].'", "'.$_POST['price'].'")');
	}
	elseif(isset($_POST['btn']) && $_POST['btn']=='update')
		if(isset($_POST['id']) && $_POST['btn']!=''){
			$id=(int)$_POST['id'];
			$db->query('UPDATE product(prod_label, prod_qt, prod_price) VALUES("'.$_POST['label'].'", "'.$_POST['quantity'].'", "'.$_POST['price'].'")');
  	}
	if(isset($_GET['task']) && $_GET['task']=="modif"){
		$tab=explode(';', $_GET['content']);
		$id=$tab[0]; $label=$tab[1]; $qt=$tab[2]; $price=$tab[3];
	}elseif(isset($_GET['task']) && $_GET['task']=="supp"){
		$db->query('DELETE FROM product WHERE prod_id="'.$_GET['id'].'"');
	}	
?>
<form method="POST" action="product.php" >
	<input type="hidden" name="id"  value="<?=$id ?>" />
	<input type="text" name="label" value="<?=$label ?>" placeholder="label" /><br />
	quantité<br />
	<input type="number" value="<?=$qt ?>" name="quantity" />
	<input type="text" value="<?=$price ?>" name="price" placeholder="price"/><br />
	<input type="submit" name="btn" value="add"/>
	<input type="submit" name="btn" value="update" /></br></br>
</form>
<?php
	echo '<table border="1">';
	$req=$db->query('SELECT * FROM product');
	while($dt=$req->fetch()){
		$data=$dt['prod_id'].';'.$dt['prod_label'].';'.$dt['prod_qt'].';'.$dt['prod_price'];
		
		echo '<tr>';
		echo '<td><a href="product.php?task=modif&content='.$data.'">modifier</a></td>';
		echo '<td><a href="product.php?task=supp&id='.$dt['prod_id'].'">supprimer</a></td>';
		echo '<td>'.$dt['prod_id'].'</td>';
		echo '<td>'.$dt['prod_label'].'</td>';
		echo '<td>'.$dt['prod_qt'].'</td>';
		echo '<td>'.$dt['prod_price'].'</td>';
		echo '</tr>';
	}
	echo '</table>';
?>