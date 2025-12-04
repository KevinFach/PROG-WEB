<?php
// Comprobar si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Recuperar los datos del formulario (Nombre, Correo, Contraseña)
    $nombre = htmlspecialchars($_POST['nombre']);
    $correo = htmlspecialchars($_POST['correo']);
    $contrasena = $_POST['contrasena']; 

    // 2. Procesar la subida de la imagen
    $target_dir = "upload/";
    $target_file = $target_dir . basename($_FILES["imagen"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $imagen_nombre = $_FILES["imagen"]["name"];

    // 3. Mover el archivo subido de la ubicación temporal a la carpeta 'upload'
    if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $target_file)) {
        $mensaje_imagen = "La imagen **" . $imagen_nombre . "** ha sido subida correctamente.";
        $imagen_ruta = $target_file; // Ruta para mostrar la imagen
    } else {
        $mensaje_imagen = "No se pudo subir la imagen.";
        $imagen_ruta = null; // No hay imagen que mostrar
    }

} else {
    // Si se intenta acceder directamente a act_post.php sin enviar el formulario
    header("Location: index.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado del Registro</title>
</head>
<body>

    <h1>Bienvenido, <?php echo $nombre; ?>!</h1>
    <p>Tu correo registrado: <?php echo $correo; ?></p>
    <p><?php echo $mensaje_imagen; ?></p>

    <?php if ($imagen_ruta): ?>
        <h2>Tu imagen subida:</h2>
        <img src="<?php echo $imagen_ruta; ?>" alt="Imagen de perfil" style="max-width: 300px; height: auto;">
    <?php endif; ?>

    <p><a href="PRT26.php">Volver al formulario</a></p>

</body>
</html>