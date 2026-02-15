<?php
require_once 'funciones.php';
// Llamamos a la función
$datos = obtenerDatosApi("https://rickandmortyapi.com/api/character");
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Personajes Rick & Morty</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <h1>Personajes de la Serie</h1>
    <a href="index.php" class="boton-volver">Volver al Inicio</a>

    <div class="contenedor">
        <?php if ($datos && isset($datos['results'])): ?>
            <?php foreach ($datos['results'] as $personaje): ?>
                <div class="tarjeta">
                    <img src="<?php echo $personaje['image']; ?>" alt="<?php echo $personaje['name']; ?>">
                    <h3>
                        <?php echo $personaje['name']; ?>
                    </h3>
                    <p>Especie:
                        <?php echo $personaje['species']; ?>
                    </p>
                    <p>Estado:
                        <?php echo $personaje['status']; ?>
                    </p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No se pudieron cargar los datos.</p>
        <?php endif; ?>
    </div>
</body>

</html>