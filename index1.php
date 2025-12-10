<?php
require_once 'autoload.php';

$gestor = new GestorVideojuegos();

// 1. Crear 50 elementos
for ($i = 1; $i <= 25; $i++) {
    $gestor->crear(new JuegoPC($i, "Juego PC $i", 19.99 + $i, "Windows 10"));
}
for ($i = 26; $i <= 50; $i++) {
    $gestor->crear(new JuegoConsola($i, "Juego Consola $i", 49.99 + $i, "PlayStation 5"));
}

// 2. Actualizar 2 elementos
$gestor->actualizar(5, "Juego PC Actualizado", 29.99);
$gestor->actualizar(30, "Juego Consola Actualizado", 59.99);

// 3. Eliminar 2 elementos
$gestor->eliminar(10);
$gestor->eliminar(40);

// 4. Mostrar listado final
echo "<h2>Listado de Videojuegos:</h2>";
foreach ($gestor->listar() as $juego) {
    $juego->mostrar();
    echo "<hr>";
}
?>