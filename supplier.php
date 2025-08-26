<?php
  $page_title = 'Lista de Proveedores';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(2);
  $products = supplier_table();
?>
<?php include_once('layouts/header.php'); ?>
  <div class="row">
     <div class="col-md-12">
       <?php echo display_msg($msg); ?>
     </div>
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-heading clearfix">
         <div class="pull-right">
           <a href="add_supplier.php" class="btn btn-primary">Agregar proveedor</a>
         </div>
        </div>
        <div class="panel-body">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th class="text-center" style="width: 50px;">#</th>
                <th class="text-center" style="width: 30%;"> Nombre </th>
                <th class="text-center" style="width: 30%;"> Numero Telefonico </th>
                <th class="text-center" style="width: 30%;"> Correo </th>
                <th class="text-center" style="width: 100px;"> Acciones </th>
                
              </tr>
            </thead>
            <tbody>
              <?php foreach ($products as $product):?>
              <tr>
                <td class="text-center"><?php echo count_id();?></td>
                <td> <?php echo remove_junk($product['name_supp']); ?></td>
                <td class="text-center"> <?php echo remove_junk($product['number_supp']); ?></td>
                <td class="text-center"> <?php echo remove_junk($product['email_supp']); ?></td>
                <td class="text-center">
                  <div class="btn-group">
                    <a href="edit_supplier.php?id=<?php echo (int)$product['id'];?>" class="btn btn-warning btn-xs"  title="Editar" data-toggle="tooltip">
                      <span class="glyphicon glyphicon-edit"></span>
                    </a>  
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
                     <a href="delete_supplier.php?id=<?php echo (int)$product['id'];?>" class="btn btn-danger btn-xs"  title="Eliminar" onclick="return Confirmar()" data-toggle="tooltip">
                      <span class="glyphicon glyphicon-trash"></span>
                    </a>
                  </div>
                </td>
              </tr>
             <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <?php include_once('layouts/footer.php'); ?>
