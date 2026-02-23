<?php

// Enunciado: Basándonos en la AP72, vamos a gestionar una excepción que nosotros lancemos y otra que se genere automáticamente

// Error Automático: Intentaremos hacer una conexión mediante PDO con unos parámetros erróneos.
// Error Forzado: Intentaremos leer un archivo json, que contiene los datos de conexión de la bbdd, inexistente.

    try {
        $data= file_get_contents("conf.json");

        if ($data == false) {
            throw new Exception("No se puede acceder al archivo");
        }

        $c = json_decode($data, true);

        if ($c == null) {
            throw new Exception("Error al leer el json");
        }

        $dsn="mysql:host=" . $c['host'] . ";dbname=" . $c['db'];
        $this->conn = new PDO($dsn, $c['userName'], $c['password']);

        echo "Conexión establecida";

    } catch (PDOException $e) {
        echo "Error de conexión a la BD.";
        echo "Mensaje de error: " . $e->getMessage();

    } catch(Exception $e){
        echo "Error";
        echo "Mensaje de error: " . $e->getMessage();
    }

?>