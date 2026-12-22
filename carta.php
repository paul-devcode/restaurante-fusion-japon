<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carta - Restaurante Fusión Japón</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="main.css">
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
    <script src="modal.js"></script>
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
                    <li class="nav-item active"><a class="nav-link" href="carta.php">Carta<span class="sr-only">(current)</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="especialidades.html">Especialidades</a></li>
                    <li class="nav-item"><a class="nav-link" href="menuGrupo.html">Menús de grupo</a></li>
                    <li class="nav-item"><a class="nav-link" href="reservas.php">Reservas</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main>
        <h1>Carta</h1>
        <img src="media/Carta0.jpg" class="img-fluid rounded mx-auto d-block" alt="foto carta principal">
        <br>
        <p>Nuestra carta es un homenaje a la rica herencia culinaria de Japón...</p>
        <p>Permítannos guiarles a través de un viaje sensorial...</p>
        <br>

        <div id="myModal" class="modal">
            <span class="close">&times;</span>
            <img class="modal-content" id="img01">
        </div>

        <section class="wrap">
            
            <?php 
            // Función para pintar una sección
            function mostrarSeccion($conn, $categoria_id, $titulo) {
                echo '<div class="wrap-title-section"><h2>' . $titulo . '</h2></div>';
                echo '<div class="wrap column-2 carta">';
                
                $stmt = $conn->prepare("SELECT nombre, descripcion, precio, imagen FROM platos WHERE categoria_id = ?");
                $stmt->bind_param("i", $categoria_id);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo '
                        <div class="plato-carta">
                            <div class="img-plato-carta">
                                <img src="media/' . e($row["imagen"]) . '" alt="' . e($row["nombre"]) . '">
                            </div>
                            <div class="title-plato-carta">
                                <h4>' . e($row["nombre"]) . '</h4>
                                <p>' . e($row["descripcion"]) . '</p>
                            </div>
                            <div class="precio-plato-carta">
                                <span>' . number_format((float) $row["precio"], 2, ',', '.') . '&nbsp;€</span>
                            </div>
                        </div>';
                    }
                }
                echo '</div>'; // Cierre de wrap column-2
            }

            // Llamamos a la función para cada categoría (IDs 1, 2, 3, 4 definidos en SQL)
            mostrarSeccion($conn, 1, "Entrantes");
            mostrarSeccion($conn, 2, "Platos principales");
            mostrarSeccion($conn, 3, "Postres");
            mostrarSeccion($conn, 4, "Comida para llevar");
            ?>

        </section>
        <br>
    </main>

    <footer class="bg-dark text-light text-center py-3">
        <div class="container">
            <p>&copy; 2024 Restaurante Fusión Japón</p>
            <p>¡<a href="reservas.php">Reserva</a> para una experiencia gastronómica única!</p>
        </div>
    </footer>
</body>
</html>
