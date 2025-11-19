<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto</title>
    <link rel="stylesheet" href="estylos.css">
</head>
<body>

    <div class="form-container">

        <div class="texto-con-foto" style="text-align:center; margin-bottom:20px;">
            <h1>Contáctame para saber de ti</h1>

            <p class="descripcion">
                Me gustaría conocerte mejor.  
                Completa el siguiente formulario y estaré encantado de leer tu mensaje.
            </p>
        </div>

        <form action="procesar.php" method="POST">

            <label>Nombre completo:</label>
            <input type="text" name="nombre_completo" required>

            <label>Correo electrónico:</label>
            <input type="email" name="correo" required>

            <label>Teléfono:</label>
            <input type="text" name="telefono" required>

            <label>Lugar de residencia:</label>
            <input type="text" name="lugar_residencia" required>

            <label>Fecha de nacimiento:</label>
            <input type="date" name="fecha_nacimiento" required>

            <label>Mensaje:</label>
            <textarea name="mensaje" required></textarea>

            <button type="submit">Enviar mensaje</button>

        </form>
    </div>
</body>
</html>