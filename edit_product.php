<!----------------------------------------------------------------->
<!--------- ARCHIVO PARA EDITAR PRODUCTOS ------------------------->
<!----------------------------------------------------------------->


<?php
  $page_title = 'Editar producto';
  require_once('includes/load.php');
   // Verificar el nivel de permiso para la pagina
   page_require_level(2);
?>
<?php
/*Manda el nombre de la tabla para mostrarla*/
$product = find_by_id('products',(int)$_GET['id']);
$all_categories = find_all('categories');
$all_suppliers = find_all('suppliers');
$all_photo = find_all('media');
if(!$product){
  $session->msg("d","Missing product id.");
  redirect('product.php');
}
?>
<?php
/*--------------------------------------------------------------*/
/* Toma los datos enviados desde el boton, los guarda en variables 
/* y se ejecuta la funcion SQL
/*--------------------------------------------------------------*/
 if(isset($_POST['product'])){
    $req_fields = array('product-title','product-categorie','product-quantity','buying-price', 'saleing-price','product-supplier' );
    validate_fields($req_fields);
 /*Toma los datos registrados en el formulario*/
   if(empty($errors)){
       $p_name  = remove_junk($db->escape($_POST['product-title']));
       $p_cat   = (int)$_POST['product-categorie'];
       $p_qty   = remove_junk($db->escape($_POST['product-quantity']));
       $p_buy   = remove_junk($db->escape($_POST['buying-price']));
       $p_sale  = remove_junk($db->escape($_POST['saleing-price']));
       $p_supp  = remove_junk($db->escape($_POST['product-supplier']));
       if (is_null($_POST['product-photo']) || $_POST['product-photo'] === "") {
         $media_id = '0';
       } else {
         $media_id = remove_junk($db->escape($_POST['product-photo']));
       }
        /*Inicia la consulta para insertar los datos*/
       $query   = "UPDATE products SET";
       $query  .=" name ='{$p_name}', quantity ='{$p_qty}',";
       $query  .=" buy_price ='{$p_buy}', sale_price ='{$p_sale}', categorie_id ='{$p_cat}', supplier_id ='{$p_supp}', media_id='{$media_id}'";
       $query  .=" WHERE id ='{$product['id']}'";
       $result = $db->query($query);
       /*Mensajes en diferentes casos*/
               if($result && $db->affected_rows() === 1){
                 $session->msg('s',"Producto ha sido actualizado. ");
                 redirect('product.php', false);
               } else {
                 $session->msg('d',' Lo siento, actualización falló.');
                 redirect('edit_product.php?id='.$product['id'], false);
               }

   } else{
       $session->msg("d", $errors);
       redirect('edit_product.php?id='.$product['id'], false);
   }
/*--------------------------------------------------------------*/
/* Inicio de plantilla para que el usuario ingrese los datos
/* todo esto mediante el form y el botton.
/*--------------------------------------------------------------*/
 }

?>

<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>
  <div class="row">
      <div class="panel panel-default">
        <div class="panel-heading">
          <strong>
            <span class="glyphicon glyphicon-th"></span>
            <span>Editar producto</span>
         </strong>
        </div>
        <div class="panel-body">
         <div class="col-md-7">
          <!--------Aqui inicia el form--------------------> 
           <form method="post" action="edit_product.php?id=<?php echo (int)$product['id'] ?>">
              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-addon">
                   <i class="glyphicon glyphicon-th-large"></i>
                  </span>
          <!--------input produt-title--------------------> 
                  <input type="text" class="form-control" name="product-title" value="<?php echo remove_junk($product['name']);?>">
               </div>
              </div>
              <div class="form-group">
                <div class="row">
                  <div class="col-md-6">
          <!--------input de product-categorie-------------------->
                    <select class="form-control" name="product-categorie">
                    <option value="">Selecciona una categoría</option>
                   <?php  foreach ($all_categories as $cat): ?>
                     <option value="<?php echo (int)$cat['id']; ?>" <?php if($product['categorie_id'] === $cat['id']): echo "selected"; endif; ?> >
                       <?php echo remove_junk($cat['name']); ?></option>
                   <?php endforeach; ?>
                 </select>
                  </div>
          <!--------input de product-supplier-------------------->
                  <div class="col-md-6">
                    <select class="form-control" name="product-supplier">
                    <option value="">Selecciona el proveedor</option>
                   <?php  foreach ($all_suppliers as $supp): ?>
                     <option value="<?php echo (int)$supp['id']; ?>" <?php if($product['supplier_id'] === $supp['id']): echo "selected"; endif; ?> >
                       <?php echo remove_junk($supp['name_supp']); ?></option>
                   <?php endforeach; ?>
                 </select>
                  </div>
          <!--------input de product-photo-------------------->
                  <div class="col-md-6">
                    <select class="form-control" name="product-photo">
                      <option value=""> Sin imagen</option>
                      <?php  foreach ($all_photo as $photo): ?>
                        <option value="<?php echo (int)$photo['id'];?>" <?php if($product['media_id'] === $photo['id']): echo "selected"; endif; ?> >
                          <?php echo $photo['file_name'] ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>
              </div>
           <!--------input produt-quantity-------------------->
              <div class="form-group">
               <div class="row">
                 <div class="col-md-4">
                  <div class="form-group">
                    <label for="qty">Cantidad</label>
                    <div class="input-group">
                      <span class="input-group-addon">
                       <i class="glyphicon glyphicon-shopping-cart"></i>
                      </span>
          
                      <input type="number" class="form-control" name="product-quantity" min="0" pattern="^[0-9]+" value="<?php echo remove_junk($product['quantity']); ?>">
                   </div>
                  </div>
                 </div>
                 <div class="col-md-4">
                  <div class="form-group">
           <!--------input produt-buying-price-------------------> 
                    <label for="qty">Precio de compra</label>
                    <div class="input-group">
                      <span class="input-group-addon">
                        <i class="glyphicon glyphicon-usd"></i>
                      </span>
                      <input type="number" class="form-control" name="buying-price" min="0" pattern="^[0-9]+" value="<?php echo remove_junk($product['buy_price']);?>">
                      <span class="input-group-addon">.00</span>
                   </div>
                  </div>
                 </div>
                  <div class="col-md-4">
                   <div class="form-group">
            <!--------input produt-saleing-price------------------->
                     <label for="qty">Precio de venta</label>
                     <div class="input-group">
                       <span class="input-group-addon">
                         <i class="glyphicon glyphicon-usd"></i>
                       </span>
                       <input type="number" class="form-control" name="saleing-price" min="0" pattern="^[0-9]+" value="<?php echo remove_junk($product['sale_price']);?>">
                       <span class="input-group-addon">.00</span>
                    </div>
                   </div>
                  </div>
               </div>
              </div>



        <!-----------Funcion para validar las acciones---------------------->
              <script type="text/javascript">
          
                function Confirmar()
                {
                  var respuesta = confirm("¿Estas seguro de realizar los cambios?");
                  if(respuesta==true){
                    return true;
                  }else{
                    
                    return false;
                  }
                }
              </script>
        <!--------Botton y finalizacion de form------------------->
              <button type="submit" name="product" class="btn btn-danger" onclick="return Confirmar()">Actualizar</button>
          </form>
         </div>
        </div>
      </div>
  </div>

<?php include_once('layouts/footer.php'); ?>
<!--------Nota final--Las consultas son realizadas en el archivo llamado SQL------------------>
<!--------Se hace mediante funciones las cuales son llamadas y ejecutadas------------------>