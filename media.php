<!---------------------------------------------------------------------------->
<!----------- ARCHIVO PARA VISUALIZAR LA MEDIA Y AGREGAR --------------->
<!---------------------------------------------------------------------------->


<?php
  $page_title = 'Lista de imagenes';
  require_once('includes/load.php');
  // VERIFICA LOS PERMISOS DEL USUARIO
  page_require_level(2);
?>
<!------------- VERIFICA ANTES DE SUBIR LA IMAGEN REQUISITOS---------------------->
<?php $media_files = find_all('media');?>
<!-------------------------------------------------------------------------------->
<?php
//------------- VERIFICA QUE EL SUBMIT NO ESTE VACIO ------------//
  if(isset($_POST['submit'])) {
//------------- FUNCION PARA SUBIR LA IMAGEN -------------------//
  $photo = new Media();
  $photo->upload($_FILES['file_upload']);
    if($photo->process_media()){
        $session->msg('s','Imagen subida al servidor.');
        redirect('media.php');
    } else{
      $session->msg('d',join($photo->errors));
      redirect('media.php');
    }

  }
//-----------------------------------------------------------------//

?>
<?php include_once('layouts/header.php'); ?>
     <div class="row">
        <div class="col-md-6">
          <?php echo display_msg($msg); ?>
        </div>

      <div class="col-md-12">
        <div class="panel panel-default">
          <div class="panel-heading clearfix">
            <span class="glyphicon glyphicon-camera"></span>
            <span>Lista de imagenes</span>
            <div class="pull-right">
              <form class="form-inline" action="media.php" method="POST" enctype="multipart/form-data">
              <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet" />
              <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" rel="stylesheet" />
              
              <div class="form-group">
                <div class="input-group">
<!-----------------------Funcion para seleccionar la imagen-------------------------------------->
                <span>Seleccione la Imagen</span>
                <label class="btn btn-default btn-sm center-block btn-file">
              <i class="fa fa-upload fa-2x" aria-hidden="true"></i>
              <input type="file"  style="display: none;" id="file-upload" type="file" name="file_upload" multiple="multiple">
              </label> 
                 <button type="submit" name="submit" class="btn btn-warning">Subir</button>
               </div>
              </div>
             </form>
<!------------------------------------- FIN DEL FORM -------------------------------------------->
            </div>
          </div>
          <div class="panel-body">
            <table class="table">
              <thead>
                <tr>
<!------------------ ESTA SECCION ES PARA MOSTRAR LAS IMAAGENES YA CARGADAS----------------------->
                  <th class="text-center" style="width: 50px;">#</th>
                  <th class="text-center">Imagen</th>
                  <th class="text-center">Nombre</th>
                  <th class="text-center" style="width: 20%;">Tipo</th>
                  <th class="text-center" style="width: 50px;">Acciones</th>
                </tr>
              </thead>
                <tbody>
                 
                <?php foreach ($media_files as $media_file): ?>
                <tr class="list-inline">
                 <td class="text-center"><?php echo count_id();?></td>
                  <td class="text-center">
                      <img src="uploads/products/<?php echo $media_file['file_name'];?>" class="img-thumbnail" />
                  </td>
                <td class="text-center">
                  <?php echo $media_file['file_name'];?>
                </td>
                <td class="text-center">
                  <?php echo $media_file['file_type'];?>
                </td>
                <td class="text-center">
<!--------------------------------------------------- FIN ----------------------------------------->
<!-------------------------- Funcion de validacion de accion ----------------------------->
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
                  <a href="delete_media.php?id=<?php echo (int) $media_file['id'];?>" class="btn btn-danger btn-xs"  title="Eliminar" onclick="return Confirmar()">
                    <span class="glyphicon glyphicon-trash"></span>
<!-------------------------- Fin  ----------------------------->
                  </a>
                </td>
               </tr>
              <?php endforeach;?>
            </tbody>
          </div>
        </div>
      </div>
</div>


<?php include_once('layouts/footer.php'); ?>
