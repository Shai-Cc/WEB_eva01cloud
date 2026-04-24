<?php
require_once "config.php";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión con la base de datos: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST["mensaje"])) {
    $mensaje = trim($_POST["mensaje"]);

    $stmt = $conn->prepare("INSERT INTO mensajes (texto) VALUES (?)");
    $stmt->bind_param("s", $mensaje);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit;
}

$resultado = $conn->query("SELECT id, texto, fecha FROM mensajes ORDER BY fecha DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Evaluación MultiCloud</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="hero">
    <div>
        <h1>Evaluación Arquitectura MultiCloud</h1>
        <p>Sí se pudo burro, sí se pudo :D</p>
    </div>
</header>

<main class="container">
    <section class="card status-card">
        <h2>Estado de la arquitectura</h2>
        <p class="success">Conexión activa entre EC2 y RDS.</p>

        <div class="architecture">
            <span>Internet</span>
            <span>→</span>
            <span>EC2 Pública</span>
            <span>→</span>
            <span>RDS Privada</span>
        </div>
    </section>

    <section class="card">
        <h2>Guardar mensaje en RDS</h2>
        <p>Aquí insertamos la información directamente en la tabla mensajes de la base de datos ^^</p>

        <form method="POST" action="index.php">
            <input type="text" name="mensaje" placeholder="Escribe un mensaje para guardar..." required>
            <button type="submit">Guardar mensaje</button>
        </form>
    </section>

    <section class="card">
        <h2>Mensajes almacenados</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Mensaje</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($fila = $resultado->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($fila["id"]); ?></td>
                        <td><?php echo htmlspecialchars($fila["texto"]); ?></td>
                        <td><?php echo htmlspecialchars($fila["fecha"]); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </section>
</main>

<footer>
    <p>All rights reserved Kuchau.</p>
</footer>

</body>
</html>

<?php
$conn->close();
?>