
<!------------------------------------------------------------------------------>
<!----------- ARCHIVO PARA AUTENTIFICAR RESPUESTA DE RECUPERACION--------------->
<!------------------------------------------------------------------------------>

<?php include_once('includes/load.php'); ?>
<?php
$req_fields = array('answer' );
validate_fields($req_fields);

//------Toma a respuesta del usuario y la guarda en variable-------------//
$answer = remove_junk($_POST['answer']);


if(empty($errors)){

//---------- Toma a respuesta del usuario para verificarla  ---------//
//----------- Se hace mediante funcion recovery_answer --------------//
  $user_id = recovery_answer($answer);

//---------- POSIBLES ACCIONES SEGUN LA RESPUESTA -------------------//
    //--- SI EL USUARIO COLOCA RESPUESTA CORRECTA -----------//
          if($user_id){
            $session->login($user_id);
            updateLastLogIn($user_id);
            redirect('change_recovery.php',false);
      //--- SI EL USUARIO COLOCA RESPUESTA INCORRECTA -----------//
          } else {
            $session->msg("d", "Respuesta Incorrecta.");
            redirect('index.php',false);
          }
      //--- SI EL USUARIO COLOCA RESPUESTA INCORRECTA -----------//
        } else {
          $session->msg("d", $errors);
          redirect('index.php',false);
        }
//---------------------- FIN ACCIONES -------------------------------//

?>
