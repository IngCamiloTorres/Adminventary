<!----------------------------------------------------------------->
<!--------- ARCHIVO PARA EDITAR PROVEEDORES------------------------>
<!----------------------------------------------------------------->



<?php
  $page_title = 'Editar producto';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(2);
?>
<?php
$product = find_by_id('suppliers',(int)$_GET['id']);

if(!$product){
  $session->msg("d","Missing product id.");
  redirect('supplier.php');
}
?>
<?php
 if(isset($_POST['supplier'])){
    $req_fields = array('Nombre','Numero','correo' );
    validate_fields($req_fields);
    $p_name  = remove_junk($db->escape($_POST['Nombre']));
    $p_number   = remove_junk($db->escape($_POST['Numero']));
    $p_email  = remove_junk($db->escape($_POST['correo']));
  
    if(empty($errors)){
       $query   = "UPDATE suppliers SET";
       $query  .=" name_supp ='{$p_name}', number_supp ='{$p_number}',";
       $query  .=" email_supp ='{$p_email}'";
       $query  .=" WHERE id ='{$product['id']}'";
       $result = $db->query($query);
               if($result && $db->affected_rows() === 1){
                 $session->msg('s',"Proveedor ha sido actualizado. ");
                 redirect('supplier.php', false);
               } else {
                 $session->msg('d',' Lo siento, actualización falló.');
                 redirect('edit_supplier.php?id='.$product['id'], false);
               }

   } else{
       $session->msg("d", $errors);
       redirect('edit_supplier.php?id='.$product['id'], false);
   }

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
           <form method="post" action="edit_supplier.php?id=<?php echo (int)$product['id'] ?>">
              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-addon">
                   <i class="glyphicon glyphicon-th-large"></i>
                  </span>
                  <input type="text" class="form-control" name="Nombre" value="<?php echo remove_junk($product['name_supp']);?>">
               </div>
              </div>
              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-addon">
                   <i class="glyphicon glyphicon-earphone"></i>
                  </span>
                  <input type="number" class="form-control" name="Numero" value="<?php echo remove_junk($product['number_supp']);?>">
               </div>
              </div>
              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-addon">
                   <i class="glyphicon glyphicon-envelope"></i>
                  </span>
                  <input type="email" class="form-control" name="correo" value="<?php echo remove_junk($product['email_supp']);?>">
               </div>
              </div>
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
              <button type="submit" name="supplier" class="btn btn-danger" onclick="return Confirmar()">Actualizar</button>
          </form>
              
             
         </div>
        </div>
      </div>
  </div>

<?php include_once('layouts/footer.php'); ?>
