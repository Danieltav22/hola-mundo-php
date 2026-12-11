<?php
$saludo = 'Hola mundo';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hola mundo | Docker</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #edf4fc; color: #133453; font-family: Arial, sans-serif; }
        main { margin: 24px; padding: 40px; max-width: 540px; background: white; border-radius: 16px; box-shadow: 0 12px 36px #13345318; }
        h1 { font-size: 44px; margin: 0 0 20px; }
        p { line-height: 1.6; }
    </style>
</head>
<body>
    <main>
        <h1><?= htmlspecialchars($saludo, ENT_QUOTES, 'UTF-8') ?></h1>
        <p>Aplicación web desarrollada en PHP y ejecutada con Apache dentro de un contenedor Docker.</p>
        <p>Electiva 2 · Práctica de creación y publicación de imágenes.</p>
    </main>
</body>
</html>
