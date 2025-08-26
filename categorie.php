<!---------------------------------------------------------------------------->
<!----------- ARCHIVO PARA AGREGAR CATEGORIAS Y VISUALIZARLAS --------------->
<!---------------------------------------------------------------------------->


<?php
  $page_title = 'Lista de categorías';
  require_once('includes/load.php');
   // Verificar el nivel de permiso para la pagina
  page_require_level(1);
if(isset($_POST['add_cat'])){
  $cat_name = remove_junk($db->escape($_POST['categorie-name']));
  $name = find_name($cat_name);
  
}
  $all_categories = find_all('categories');
?>
<?php
/*--------------------------------------------------------------*/
/* Toma los datos enviados desde el boton, los guarda en variables 
/* y se ejecuta la funcion SQL
/*--------------------------------------------------------------*/

if(isset($name) and $name == $cat_name){
  echo "<script>alert('La categoria ya existe');</script>";

 }else{
  if(isset($_POST['add_cat'])){
/*--------------Toma los datos registrados en el formulario---------------*/
     $req_field = array('categorie-name');
     validate_fields($req_field);
/*-----------Guarda los datos para ser usadas en la consulta--------------*/
     $cat_name = remove_junk($db->escape($_POST['categorie-name']));
     if(empty($errors)){
/*--------------Inicia la consulta para insertar los datos----------------*/
        $sql  = "INSERT INTO categories (name)";
        $sql .= " VALUES ('{$cat_name}')";
/*--------------Mensajes en diferentes casos----------------------------*/
        if($db->query($sql)){
          $session->msg("s", "Categoría agregada exitosamente.");
          redirect('categorie.php',false);
        } else {
          $session->msg("d", "Lo siento, registro falló");
          redirect('categorie.php',false);
        }
     } else {
       $session->msg("d", $errors);
       redirect('categorie.php',false);
     }
   }
 }
 
?>
<?php include_once('layouts/header.php'); ?>
<!------------------------------------------------------------>
<!-----------Inicio formulario Agregar categorias------------->
<!------------------------------------------------------------>

  <div class="row">
     <div class="col-md-12">
       <?php echo display_msg($msg); ?>
     </div>
  </div>
   <div class="row">
    <div class="col-md-5">
      <div class="panel panel-default">
        <div class="panel-heading">
          <strong>
            <span class="glyphicon glyphicon-th"></span>
            <span>Agregar categoría</span>
         </strong>
        </div>
        <div class="panel-body">
<!---------------------- Inicio formulario form --------------------------------->
          <form method="post" action="categorie.php">
            <div class="form-group">
      <!-----------Inicio  input categorie-name ------------->
                <input type="text" class="form-control" name="categorie-name" placeholder="Nombre de la categoría" required>
            </div>
            <button type="submit" name="add_cat" class="btn btn-primary">Agregar categoría</button>
        </form>
<!--------------------------FIN FORM--------------------------------------------->
        </div>
      </div>
    </div>
    <div class="col-md-7">
    <div class="panel panel-default">
      <div class="panel-heading">
        <strong>
          <span class="glyphicon glyphicon-th"></span>
<!-----------Muestra la lista de categorias que hay de momento------------->
          <span>Lista de categorías</span>
       </strong>
      </div>
        <div class="panel-body">
          <table class="table table-bordered table-striped table-hover">
            <thead>
    <!-----------Aqui carga los datos y los muestra por el nombre------------->
                <tr>
                    <th class="text-center" style="width: 50px;">#</th>
                    <th>Categorías</th>
                    <th class="text-center" style="width: 100px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
              <?php foreach ($all_categories as $cat):?>
                <tr>
                    <td class="text-center"><?php echo count_id();?></td>
                    <td><?php echo remove_junk(ucfirst($cat['name'])); ?></td>
                    <td class="text-center">
                      <div class="btn-group">
                        <a href="edit_categorie.php?id=<?php echo (int)$cat['id'];?>"  class="btn btn-xs btn-warning" data-toggle="tooltip" title="Editar">
                          <span class="glyphicon glyphicon-edit"></span>
                        </a>
<!----------------------- FIN MUESTRA DE CATEGORIAS------------------------------->

    <!-----------Funcion de validacion de accion------------->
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
    <!----------------------- FIN FUNCION -------------------->
       <!----------- Boton de eliminacion ------------->
                        <a href="delete_categorie.php?id=<?php echo (int)$cat['id'];?>"  class="btn btn-xs btn-danger" data-toggle="tooltip" onclick="return Confirmar()" title="Eliminar">
                          <span class="glyphicon glyphicon-trash"></span>
                        </a>
       <!---------------- FIN BOTON ------------------->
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
  </div>
  <?php include_once('layouts/footer.php'); ?>
