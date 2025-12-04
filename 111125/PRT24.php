<?php
$errores = [];
$nombre = $email = $genero = "";
$intereses = [];
$foto = "";
$resumen = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    if (strlen($nombre) < 3) {
        $errores["nombre"] = "El nombre debe tener al menos 3 caracteres.";
    }

    $email = trim($_POST["email"] ?? "");
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores["email"] = "El correo electrónico no es válido.";
    }

    $genero = $_POST["genero"] ?? "";
    if (!in_array($genero, ["Masculino", "Femenino", "Otro"])) {
        $errores["genero"] = "Selecciona un género válido.";
    }

    $intereses = $_POST["intereses"] ?? [];
    if (count($intereses) < 2) {
        $errores["intereses"] = "Selecciona al menos 2 intereses.";
    }

    if (!isset($_POST["terminos"])) {
        $errores["terminos"] = "Debes aceptar los términos y condiciones.";
    }

    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] === UPLOAD_ERR_OK) {
        $archivoTmp = $_FILES["foto"]["tmp_name"];
        $nombreArchivo = basename($_FILES["foto"]["name"]);
        $tamaño = $_FILES["foto"]["size"];
        $tipo = mime_content_type($archivoTmp);

        $extensionesPermitidas = ["image/jpeg", "image/png", "image/webp"];
        if (!in_array($tipo, $extensionesPermitidas)) {
            $errores["foto"] = "Solo se permiten imágenes JPG, PNG o WebP.";
        } elseif ($tamaño > 1024 * 1024) {
            $errores["foto"] = "La imagen no puede superar 1MB.";
        } else {
            $destino = "img/" . uniqid() . "_" . $nombreArchivo;
            move_uploaded_file($archivoTmp, $destino);
            $foto = $destino;
        }
    } else {
        $errores["foto"] = "Debes subir una imagen válida.";
    }

    if (empty($errores)) {
        $resumen = true;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario PHP</title>
</head>
<body>

<?php if ($resumen): ?>
    <h2>Registro exitoso</h2>
    <p><strong>Nombre:</strong> <?= htmlspecialchars($nombre) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
    <p><strong>Género:</strong> <?= htmlspecialchars($genero) ?></p>
    <p><strong>Intereses:</strong> <?= implode(", ", $intereses) ?></p>
    <img src="<?= htmlspecialchars($foto) ?>" alt="Foto" width="100" height="100">
<?php else: ?>
    <form method="POST" enctype="multipart/form-data">
        <h2>Registro</h2>

        <label>Nombre:</label><br>
        <input type="text" name="nombre" value="<?= htmlspecialchars($nombre) ?>"><br>
        <?php if (isset($errores["nombre"])) echo "<span>{$errores["nombre"]}</span><br>"; ?>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?= htmlspecialchars($email) ?>"><br>
        <?php if (isset($errores["email"])) echo "<span>{$errores["email"]}</span><br>"; ?>

        <label>Género:</label><br>
        <input type="radio" name="genero" value="Masculino" <?= $genero=="Masculino"?"checked":"" ?>> Masculino<br>
        <input type="radio" name="genero" value="Femenino" <?= $genero=="Femenino"?"checked":"" ?>> Femenino<br>
        <input type="radio" name="genero" value="Otro" <?= $genero=="Otro"?"checked":"" ?>> Otro<br>
        <?php if (isset($errores["genero"])) echo "<span>{$errores["genero"]}</span><br>"; ?>

        <label>Intereses:</label><br>
        <?php
        $opciones = ["Deportes", "Música", "Cine", "Tecnología", "Viajes"];
        foreach ($opciones as $op):
        ?>
            <input type="checkbox" name="intereses[]" value="<?= $op ?>" <?= in_array($op, $intereses) ? "checked" : "" ?>> <?= $op ?><br>
        <?php endforeach; ?>
        <?php if (isset($errores["intereses"])) echo "<span>{$errores["intereses"]}</span><br>"; ?>

        <label>Foto:</label><br>
        <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp"><br>
        <?php if (isset($errores["foto"])) echo "<span>{$errores["foto"]}</span><br>"; ?>

        <br>
        <input type="checkbox" name="terminos" <?= isset($_POST["terminos"]) ? "checked" : "" ?>> Acepto los términos y condiciones<br>
        <?php if (isset($errores["terminos"])) echo "<span>{$errores["terminos"]}</span><br>"; ?>

        <br>
        <button type="submit">Enviar</button>
    </form>
<?php endif; ?>

</body>
</html>
