<?php

namespace Controllers;

use Model\Cita;
use MVC\Router;

class CitaController {
    public static function index( Router $router ) {

        session_start();

        isAuth();

        $usuarioId = (int) $_SESSION['id'];
        $consulta = "SELECT citas.id, citas.fecha, citas.hora, citas.usuarioId, ";
        $consulta .= "GROUP_CONCAT(servicios.nombre ORDER BY servicios.nombre SEPARATOR ', ') AS servicios, ";
        $consulta .= "SUM(servicios.precio) AS total ";
        $consulta .= "FROM citas ";
        $consulta .= "LEFT JOIN citasServicios ON citasServicios.citaId = citas.id ";
        $consulta .= "LEFT JOIN servicios ON servicios.id = citasServicios.servicioId ";
        $consulta .= "WHERE citas.usuarioId = {$usuarioId} ";
        $consulta .= "GROUP BY citas.id, citas.fecha, citas.hora, citas.usuarioId ";
        $consulta .= "ORDER BY citas.fecha DESC, citas.hora DESC";

        $citas = Cita::SQL($consulta);

        $router->render('cita/index', [
            'nombre' => $_SESSION['nombre'],
            'id' => $_SESSION['id'],
            'citas' => $citas
        ]);
    }
}