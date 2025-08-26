<!----------------------------------------------------------------->
<!--------- ARCHIVO DEL HOME, PANTALLA INICIO --------------------->
<!----------------------------------------------------------------->


<?php
  $page_title = 'Home Page';
  require_once('includes/load.php');
  /*----------------- Verifica que exista la sesion, si no redirige a login------------------------ */
  if (!$session->isUserLoggedIn(true)) { redirect('index.php', false);}
  /*------------------------------------------------------------------------------------------------*/

?>
<?php include_once('layouts/header.php'); ?>

<html>
<?php echo display_msg($msg); ?>
<!------------------------------------------------------------------------------>
<!--------------------|| Carga imagen Adminventary ||--------------------------->
      <style>
        body {
        
          background-image:url('images/bg-02.jpg');
          background-repeat: no-repeat;
          background-size: 100% 100%;
          background-attachment: fixed;
        }
      </style>
<!---------------------------||  FIN  ||----------------------------------------->

</div>
<?php include_once('layouts/footer.php'); ?>

