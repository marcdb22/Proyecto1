<?php

// require_once 'DBCommand.php'; 

class UserManager
{
    private $dbCommand;

    public function __construct($dbCommand)
    {
        $this->dbCommand = $dbCommand;
    }

    public function register($username, $name, $lastname, $password, $email, $gender, $def_lang)
    {
        if (empty($username) || empty($name) || empty($lastname) || empty($password) || empty($email) || empty($gender) || empty($def_lang)) {
            echo "Todos los campos son obligatorios.";
        } else {
            try {
                $result = $this->dbCommand->execute('sp_user_register', array($username, $name, $lastname, $password, $email, $gender, $def_lang));
                $xml = simplexml_load_string($result);
                if ($xml->head->errors->error->num_error == "0") {
                    $register_code = $this->dbCommand->execute('sp_wdev_get_registercode', array($username, 0));

                    // URL del Web App desplegado en Google Apps Script
                    //url pau
                    // $url = 'https://script.google.com/macros/s/AKfycbzs-WaweIA_cKNVVgqqPmianx7dn4wPI7AflDvM78iUcP8pUoYNh5u5Dg7nBlkofdKu/exec';

                    //url Pol
                    $url = 'https://script.google.com/macros/s/AKfycbxAQsgiFCg31C-G1MzD27GjZTo0Owa22XBoGJQzu2AT-WV8lWj76kud2WOuxLaxpH6OYw/exec';

                    // Parámetros del correo electrónico
                    $destinatario = $email;
                    $asunto = 'Código de registro.';
                    $cuerpo = $name . ', su código de verificación es ' . $register_code . '.';
                    $adjunto = null;

                    // Llamada a la función para enviar el correo
                }
                // Establecer el encabezado para XML
                header('Content-Type: text/xml');

                // Mostrar la respuesta XML
                echo $result;

            } catch (PDOException $e) {
                echo 'Error: ' . $e->getMessage();
            }
        }
    }

   
    public function login($username, $password)
    {
        if (empty($username) || empty($password)) {
            echo "Todos los campos son obligatorios.";
        } else {
            try {
                $result = $this->dbCommand->execute('sp_user_login', array($username, $password));
                $xml = simplexml_load_string($result);
                header('Content-Type: text/xml');
                echo $xml->asXML();
            } catch (PDOException $e) {
                echo 'Error: ' . $e->getMessage();
            }
        }
    }

    public function logout($username)
    {
        try {
            $result = $this->dbCommand->execute('sp_user_logout', array($username));
            $xml = simplexml_load_string($result);
            header('Content-Type: text/xml');
            echo $xml->asXML();
        } catch (PDOException $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }

   

  public function reservar($username, $code)
{
    if (empty($username) || empty($code)) {
        header('Content-Type: text/xml');
        echo "<Response><Result>Todos los campos son obligatorios.</Result></Response>";
        return;
    } 

    try {
        // Ejecutamos el procedimiento
        $result = $this->dbCommand->execute('sp_user_reservar', array($username, $code));

        header('Content-Type: text/xml');

        // Si $result viene como un string directo del XML de SQL
        // Asegúrate de que tu DAO devuelva el valor de la columna 'ResultXML'
        if (is_array($result) && isset($result[0]['ResultXML'])) {
            echo $result[0]['ResultXML'];
        } else {
            echo $result; 
        }

    } catch (Exception $e) {
        header('Content-Type: text/xml');
        echo "<Response><Result>Error: " . $e->getMessage() . "</Result></Response>";
    }
}
}
    
?>