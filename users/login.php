
    <?php
        error_reporting( E_ALL );
        ini_set( "display_errors", 1 );    
        require "../util/conexion.php";
        
    ?>
    <?php
        function depurar($entrada) : string {
            $salida = htmlspecialchars($entrada);
            $salida = trim($salida);
            $salida = stripslashes($salida);
            $salida = preg_replace("!\s+!", " ", $salida);        
            return $salida;
        }

        if($_SERVER["REQUEST_METHOD"] == "POST"){
            $email = $_POST["email"];
            $password = $_POST["password"];

            /* LLamada a las bases de datos de usuarios y veterinarios*/

            $sql = $_conexion -> prepare("SELECT * FROM clientes WHERE email = ?");
            $sql_vet = $_conexion -> prepare("SELECT * FROM empleados WHERE email = ?");

            $sql -> bind_param("s", $email);
            $sql_vet -> bind_param("s", $email);

            $sql -> execute();
            $sql_vet -> execute();


            $result = $sql -> get_result();
            $result_vet = $sql_vet -> get_result();

            //var_dump($resultado);

            if($result -> num_rows == 0  && $result_vet -> num_rows == 0 ){
                //Comprobamos si no coincide en ninguna BBDD
                $err_email = "El email introducido es erroneo";
            } else if ($result -> num_rows != 0) {
                //Comprobamos si la coincidencia está en la BBDD de usuarios y si es así verificamos la contraseña
                $data_user = $result -> fetch_assoc();

                /**
                 *  Podemos acceder a:
                 * 
                 *  $data_client["email"];
                 *  $data_client["contrasena"];
                 */
                //var_dump($data_user["contrasena"]);
                //var_dump($data_user["id_usuario"]);

                $access_achieved = password_verify($password, $data_user["contrasena"]);
                var_dump($access_achieved); //Devuelve un true o false si coincide o no.

                if($access_achieved){
                        //contraseña y email correctos
                        session_start();
                        $_SESSION["client_email"] = $email;
                        //$_COOKIE["loquesea"] = $loquesea;
                        header("location: ../views/cliente/cliente.php"); //Cambiar a direccion buena
                        exit;
                    
                } else {
                    $err_password = "La contraseña introducida es incorrecta";
                }

            } else if ($result_vet -> num_rows != 0){
                //Comprobamos si la coincidencia está en la BBDD de Veterinarios y si es así verificamos la contraseña
                $data_vet = $result_vet -> fetch_assoc();

                /**
                 *  Podemos acceder a:
                 * 
                 *  $data_vet["email"];
                 *  $data_vet["password"];
                 */

                
                $access_achieved = password_verify($password, $data_vet["contrasena"]);
                var_dump($access_achieved); //Devuelve un true o false si coincide o no.

                if($access_achieved){
                    //contraseña y email correctos
                    if($data_vet["tipo"] == "veterinario"){
                    session_start();
                    $_SESSION["vet_email"] = $email;
                    //$_COOKIE["loquesea"] = $loquesea;                   
                    header("location: ../views/veterinario/veterinario.php"); //Cambiar a direccion buena
                    exit;
                    } else {
                        session_start();
                        $_SESSION["vet_aux"] = $email;
                        //$_COOKIE["loquesea"] = $loquesea;
                        header("location: ../views/veterinario/veterinario.php"); //Cambiar a direccion buena
                        exit;
                    }
                } else {
                    $err_password = "La contraseña introducida es incorrecta";
                }
            }
        }


    ?>
