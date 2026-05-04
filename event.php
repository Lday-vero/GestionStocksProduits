<?php   
	$event_id=''; $event_name=''; $event_descrip='';$event_capacity='';$event_price='';$event_date='';
	$db=new PDO('mysql:host=127.0.0.1;dbname=essai', 'root', '');
	//ADD
	if(isset($_POST['btn']) && $_POST['btn']=='add'){
		$db->query('INSERT INTO event(event_name,event_descrip,event_capacity,event_price,event_date) VALUES("'.$_POST['id'].'", "'.$_POST['name'].'", "'.$_POST['descrip'].'" , "'.$_POST['capaciy'].'", "'.$_POST['price'].'")');
	}

	//UPDATE
	   elseif (isset($_POST['btn']) && $_POST['btn'] == 'update') {
        $db->query('UPDATE event SET event_name="'.$_POST['name'].'", event_descrip="'.$_POST['descrip'].'", event_capacity="'.$_POST['capacity'].'", event_price="'.$_POST['price'].'", event_date="'.$_POST['date'].'"  WHERE event_id="'.$_POST['id'].'"');
    }
        //MODIFIER 
	if(isset($_GET['task']) && $_GET['task']=="modif"){
		$tab=explode(';', $_GET['content']);
		$date=$tab[0]; $name=$tab[1]; $capacity=$tab[2]; $price=$tab[3];
	}elseif(isset($_GET['task']) && $_GET['task']=="supp"){
		$db->query('DELETE FROM event WHERE event_id="'.$_GET['id'].'"');
	}	

?>
<?php
		ob_start();
	?>
<form method="POST"  action="event.php">
	<nav>
	<ul>
		<li>Dashboard</li>
		<li>Event list</li>
		<li>Creat event</li>
		<li>Deconnexion</li>
		<li>Creat entreprise</li>

	</ul>
</nav>

	<input type ="date" name ="insc" placeholder ="Date" required/></br></br>	
	<input type="text" name="insc" placeholder="name" required/></br></br>
	<textarea cols="10" rows="5" placeholder="Description"></textarea></br></br>
		
	</br>
	<input type="number" name="insc" placeholder="Capacity" required/>
	<input type="number"  name="sign" placeholder="Price" required/></br></br></br>
	<input type="submit" name="btn" value="add"/>
	<input type="submit" name="btn" value="update" /></br></br>
</form>


<?php
	echo '<table border="1">';
	echo '<tr>
		<td>    </td>
		<td>    </td>
        	<td>Date</td>
        	<td>Name</td>7
        	<td>Capacity</td>
        	<td>Price</td>
      	     </tr>';
 
	$req = $db->query('SELECT * FROM event');
	while ($dt = $req->fetch()) {
    		$data = $dt['event_id'].';'. $dt['event_date'].';'. $dt['event_name'].';'.$dt['event_descrip'].';'.$dt['event_capacity'].';'.$dt['event_price'];
       		echo '<tr>';
       		echo '<td><a href="event.php?task=modif&content='.$data.'">modifier</a> </td>';
       		echo '<td><a href="event.php?task=suppr&id='.$dt['event_id'].'">supprimer</a> </td>';
		echo '<td>'.$dt['event_date'].'</td>';
    		echo '<td>'.$dt['event_name'].'</td>';
    		echo '<td>'.$dt['event_capacity'].'</td>';
    		echo '<td>'.$dt['event_price'].'</td>';
    		echo '</tr>';
	}
	echo '</table>';
?>