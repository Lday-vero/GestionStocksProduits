<?php
$stock_date=''; $stock_quantity=''; $prod_id='';

$db = new PDO('mysql:host=127.0.0.1;dbname=essai', 'root', "");

// Pour Charger mes produits
$reqProducts = $db->query("SELECT prod_id, prod_label FROM product");

// Ajouter UNE QUANTITÉ au stock
if(isset($_POST['btn']) && $_POST['btn']=='add'){

    // Vérifier si ce produit existe déjà dans le stock
    $reqCheck = $db->prepare("SELECT stock_id, stock_quantity FROM stock WHERE prod_id = ?");
$reqCheck = $db->prepare("SELECT stock_id, stock_quantity FROM stock WHERE prod_id = ?");
$reqCheck->execute([$_POST['product_id']]);
$data = $reqCheck->fetch();
    if($data){ 
        //  S'il  existe  on additionne la nouvelle quantité
	$newQuantity = (int)$data['stock_quantity'] + (int)$_POST['quantity'];
        	$reqUpdate = $db->prepare('UPDATE stock 
                          SET stock_quantity = ?, stock_date = ?
                          WHERE stock_id = ?');

$reqUpdate->execute([
    $newQuantity,
    $_POST['date'],
    $data['stock_id']
]);
    }
    else{
        // Sinon  on crée une nouvelle ligne
	$reqInsert = $db->prepare('INSERT INTO stock(stock_date, stock_quantity, prod_id) VALUES(?, ?, ?)');
$reqInsert->execute([
    $_POST['date'],
    $_POST['quantity'],
    $_POST['product_id']
]);
          }
}
// SUPPRIMER
if(isset($_GET['task']) && $_GET['task']=='suppr' && isset($_GET['id'])){
    $id = (int)$_GET['id'];
    $db->query("DELETE FROM stock WHERE stock_id=$id");
    header('Location: stock.php'); // recharger la page après suppression
    exit();
}

// MODIFIER 
if(isset($_GET['task']) && $_GET['task']=='modif' && isset($_GET['id'])){
    $id = (int)$_GET['id'];
    $req = $db->query("SELECT * FROM stock WHERE stock_id=$id");
    $stock = $req->fetch();
    $stock_date = $stock['stock_date'];
    $stock_quantity = $stock['stock_quantity'];
    $prod_id = $stock['prod_id'];
}

?>

<form method="POST" action="stock.php">
    <select name="product_id">
        <option value="">select product</option>
        <?php while($p = $reqProducts->fetch()) { ?>
            <option value="<?= $p['prod_id'] ?>"><?= $p['prod_label'] ?></option>
        <?php } ?>
    </select>
    <br><br>

    <input type="date" name="date" placeholder="date"/>
    <input type="number" name="quantity" placeholder="quantity"/>
    <br><br>

    <input type="submit" name="btn" value="add"/>
</form>

<?php
echo '<table border="1">';
$req = $db->query('SELECT * FROM stock');

while($dt = $req->fetch()){
    echo '<tr>';

    // 
    echo '<td><a href="stock.php?task=modif&id='.$dt['stock_id'].'">modifier</a></td>';
    echo '<td><a href="stock.php?task=suppr&id='.$dt['stock_id'].'">supprimer</a></td>';
    echo '<td>'.$dt['stock_date'].'</td>';
    echo '<td>'.$dt['stock_quantity'].'</td>';
    echo '<td>'.$dt['prod_id'].'</td>';
    echo '</tr>';
}

echo '</table>';
?>








