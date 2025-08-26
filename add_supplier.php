<!---------------------------------------------------------------------------->
<!----------- ARCHIVO PARA AGREGAR PROVEEDORES CON FORMULARIOS --------------->
<!---------------------------------------------------------------------------->

<?php
  $page_title = 'Agregar proveedor';
  require_once('includes/load.php');
  // Validacion de requerimiento de nivel
  page_require_level(2);

?>
<?php
//----------------------------------------------------------------------------//
//----------- Funciones para agregar proveedores -----------------------------//
 if(isset($_POST['add_supplier'])){
   $req_fields = array('Nombre','Numero','correo' );
   validate_fields($req_fields);
  //--------------- TOMA TODOS LOS POST Y LOS GAURDA EN VARIABLES --------------//
   $p_name  = remove_junk($db->escape($_POST['Nombre']));
   $p_cat   = remove_junk($db->escape($_POST['Numero']));
   $p_qty   = remove_junk($db->escape($_POST['correo']));


   if(empty($errors)){
 //-------------------- FUNCION SQL  PARA INSERTAR PROVEEDORES--------------------------//
     $sql  = "INSERT INTO suppliers(name_supp,number_supp,email_supp)";
     $sql .= " VALUES ('{$p_name}','{$p_cat}','{$p_qty}');";
  //----------------------------------------------------------------------------------//

//---------------------- POSIBLES ACCIONES DESPUES DE INSERTAR O NO LOS DATOS ----------//
     if($db->query($sql)){
       $session->msg('s',"Proveedor agregado exitosamente. ");
       redirect('supplier.php', false);
     } else {
       $session->msg('d',' Lo siento, registro falló.');
       redirect('supplier.php', false);
     }

   } else{
     $session->msg("d", $errors);
     redirect('add_supplier.php',false);
   }

 }
//------------------------------- FIN ---------------------------------------------//

?>
<!-------------------------------------------------------------------------------->
<!----- INICIO FORMULARIO PARA AGREGAR PROVEEDOR, SOLICITA LOS DATOS ------------->
<!-------------------------------------------------------------------------------->

<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>
  <div class="row">
  <div class="col-md-9">
      <div class="panel panel-default">
        <div class="panel-heading">
          <strong>
            <span class="glyphicon glyphicon-th"></span>
            <span>Agregar proveedor</span>
         </strong>
        </div>
        <div class="panel-body">
         <div class="col-md-12">
          <form method="post" action="add_supplier.php" class="clearfix">
              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-addon">
                   <i class="glyphicon glyphicon-th-large"></i>
                  </span>
                  <input type="text" class="form-control" name="Nombre" placeholder="Nombre Proveedor">
               </div>
              </div>
              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-addon">
                   <i class="glyphicon glyphicon-earphone"></i>
                  </span>
                  <input type="number" maxlength="10" class="form-control" name="Numero" placeholder="Numero de telefono">
               </div>
              </div>
              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-addon">
                   <i class="glyphicon glyphicon-envelope"></i>
                  </span>
                  <input type="email" class="form-control" name="correo" placeholder="Direccion de correo">
               </div>
              </div>
              
              <button type="submit" name="add_supplier" class="btn btn-danger">Agregar proveedor</button>
          </form>
<!-------------------------------------------------------------------------------->
<!-------------------- FIN FORMULARIO DE PROVEEDORES ----------------------------->
<!-------------------------------------------------------------------------------->

         </div>
        </div>
      </div>
    </div>
  </div>

<?php include_once('layouts/footer.php'); ?>
