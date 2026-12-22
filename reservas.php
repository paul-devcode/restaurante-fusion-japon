<?php
require 'db.php';

const MAX_PERSONAS = 20;

$errores = [];
$exito = isset($_GET['ok']);
$datos = ['nombre' => '', 'personas' => '', 'fecha' => '', 'hora' => '', 'comentarios' => '', 'plato_id' => ''];

// Platos para el desplegable
$platos = [];
foreach ($conn->query("SELECT id, nombre FROM platos ORDER BY nombre ASC") as $fila) {
    $platos[$fila['id']] = $fila['nombre'];
}

// Procesar el formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($datos as $campo => $valor) {
        $recibido = $_POST[$campo] ?? '';
        $datos[$campo] = is_string($recibido) ? trim($recibido) : '';
    }

    // El navegador ya valida, pero el servidor no puede fiarse de lo que recibe
    if ($datos['nombre'] === '' || mb_strlen($datos['nombre']) > 100) {
        $errores[] = "Escribe un nombre de 100 caracteres como máximo.";
    }

    $personas = filter_var($datos['personas'], FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => MAX_PERSONAS]
    ]);
    if ($personas === false) {
        $errores[] = "El número de personas debe estar entre 1 y " . MAX_PERSONAS . ".";
    }

    $momento = DateTime::createFromFormat('!Y-m-d H:i', $datos['fecha'] . ' ' . $datos['hora']);
    if (!$momento || $momento->format('Y-m-d H:i') !== $datos['fecha'] . ' ' . $datos['hora']) {
        $errores[] = "La fecha o la hora no son válidas.";
    } elseif ($momento < new DateTime()) {
        $errores[] = "La reserva debe ser para una fecha futura.";
    }

    if (mb_strlen($datos['comentarios']) > 1000) {
        $errores[] = "Los comentarios no pueden superar los 1000 caracteres.";
    }

    $platoId = $datos['plato_id'] === '' ? null : $datos['plato_id'];
    if ($platoId !== null && !isset($platos[$platoId])) {
        $errores[] = "El plato seleccionado no existe.";
    }

    if (!$errores) {
        try {
            $stmt = $conn->prepare(
                "INSERT INTO reservas (nombre, personas, fecha, hora, comentarios, plato_interes_id)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param("sisssi", $datos['nombre'], $personas, $datos['fecha'], $datos['hora'], $datos['comentarios'], $platoId);
            $stmt->execute();

            // Redirigir evita que se repita la reserva al recargar la página
            header("Location: reservas.php?ok=1");
            exit;
        } catch (mysqli_sql_exception $ex) {
            error_log($ex->getMessage());
            $errores[] = "No se ha podido guardar la reserva. Inténtalo de nuevo más tarde.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservas - Restaurante Fusión Japón</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="main.css">
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <img src="media/Logo3.jpg" alt="logo" class="logo">
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="index.html">Restaurante</a></li>
                    <li class="nav-item"><a class="nav-link" href="carta.php">Carta</a></li>
                    <li class="nav-item"><a class="nav-link" href="especialidades.html">Especialidades</a></li>
                    <li class="nav-item"><a class="nav-link" href="menuGrupo.html">Menús de grupo</a></li>
                    <li class="nav-item active"><a class="nav-link" href="reservas.php">Reservas<span class="sr-only">(current)</span></a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main>
        <h1>Reservas</h1>
        <br>
        <img src="media/reservas.jpg" class="img-fluid rounded mx-auto d-block" alt="foto reservas">
        <br>

        <form class="formulario" action="" method="POST">
            <h2>Reserva tu mesa</h2>
            
            <?php if ($exito): ?>
                <div class="alert alert-success mt-3">¡Reserva realizada con éxito!</div>
            <?php endif; ?>
            <?php foreach ($errores as $error): ?>
                <div class="alert alert-danger mt-3"><?= e($error) ?></div>
            <?php endforeach; ?>

            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" maxlength="100" value="<?= e($datos['nombre']) ?>" required>

            <label for="personas">Número de personas:</label>
            <input type="number" id="personas" name="personas" min="1" max="<?= MAX_PERSONAS ?>" value="<?= e($datos['personas']) ?>" required>

            <label for="fecha">Fecha:</label>
            <input type="date" id="fecha" name="fecha" min="<?= date('Y-m-d') ?>" value="<?= e($datos['fecha']) ?>" required>

            <label for="hora">Hora:</label>
            <input type="time" id="hora" name="hora" value="<?= e($datos['hora']) ?>" required>
            
            <label for="plato_id">¿Te interesa algún plato en especial? (Opcional):</label>
            <select name="plato_id" id="plato_id" class="form-control mb-3">
                <option value="">-- Seleccionar plato --</option>
                <?php foreach ($platos as $id => $nombrePlato): ?>
                    <option value="<?= $id ?>" <?= (string) $id === $datos['plato_id'] ? 'selected' : '' ?>><?= e($nombrePlato) ?></option>
                <?php endforeach; ?>
            </select>

            <label for="comentarios">Comentarios adicionales:</label>
            <textarea id="comentarios" name="comentarios" rows="4"><?= e($datos['comentarios']) ?></textarea>

            <button type="submit">Reservar ahora</button>
        </form>
    </main>

    <footer class="bg-dark text-light text-center py-3">
        <div class="container">
            <p>&copy; 2024 Restaurante Fusión Japón</p>
            <p>¡<a href="reservas.php">Reserva</a> para una experiencia gastronómica única!</p>
        </div>
    </footer>
</body>
</html>
