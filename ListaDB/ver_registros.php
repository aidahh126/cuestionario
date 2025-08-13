<?php
$conexion = new mysqli("localhost", "root", "", "ListaDB",  2025);
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

$resultado = $conexion->query("SELECT * FROM registros ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Lista de Registros</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding: 0 20px 40px 20px;
            color: #333;
        }
        h1 {
            text-align: center;
            margin-top: 30px;
            font-weight: 700;
        }
        table {
            width: 90%;
            max-width: 800px;
            margin: 20px auto 40px auto;
            border-collapse: collapse;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            font-size: 1rem;
        }
        table th, table td {
            padding: 12px 20px;
            text-align: left;
        }
        table thead {
            background-color: #007bff;
            color: white;
            font-weight: 600;
            text-transform: uppercase;
        }
        table tbody tr:nth-child(even) {
            background-color: #f1f5f9;
        }
        table tbody tr:hover {
            background-color: #d0e7ff;
            cursor: pointer;
        }
        a {
            display: inline-block;
            margin: 0 auto 40px auto;
            text-align: center;
            text-decoration: none;
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }
        a:hover {
            background-color: #0056b3;
        }
        .table-container {
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <h1>Lista de registros</h1>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Apellidos</th>
                    <th>Nombres</th>
                    <th>Matrícula</th>
                    <th>Correo</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($fila = $resultado->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($fila['id']) ?></td>
                        <td><?= htmlspecialchars($fila['apellidos']) ?></td>
                        <td><?= htmlspecialchars($fila['nombres']) ?></td>
                        <td><?= htmlspecialchars($fila['matricula']) ?></td>
                        <td><?= htmlspecialchars($fila['correo']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <a href="index.html">Volver</a>
</body>
</html>
<?php
$conexion->close();
?>
