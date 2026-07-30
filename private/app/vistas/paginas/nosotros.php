<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-store">
    <meta http-equiv="Expires" content="0">
    <title>
        <?php echo $datos['titulo']; ?>
    </title>

    <meta name="description" content="Conoce nuestra historia, misión y valores.">
    <meta name="author" content="Empresa">
    <link rel="shortcut icon" href="<?php echo RUTA_URL; ?>/recursos/favicon/favicon.png" type="image/x-icon">

    <link rel="stylesheet" href="<?php echo RUTA_URL; ?>/code/css/vistas/nosotros.css">
</head>
<body>
    <?php
    require_once __DIR__ . '/../reutilizables/menu-principal.php';
    ?>

    <div class="seccion-1 nosotros-banner">
        <div class="modulo-11">
            <div class="bloque-111">
                <div class="contenido-1111">
                    <h1>
                        <?php echo $datos['titulo']; ?>
                    </h1>
                    <p>
                        <?php echo $datos['descripcion']; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="seccion-2 nosotros-informacion">
        <div class="modulo-21">
            <div class="bloque-211">
                <div class="contenido-2111">
                    <h2>
                        Nuestra Empresa
                    </h2>
                    <p>
                        Trabajamos para ofrecer soluciones confiables, accesibles y orientadas a nuestros clientes.
                    </p>
                </div>
            </div>
            <div class="bloque-212">
                <div class="contenido-2121">
                    <img class="icono-2121"src="<?php echo RUTA_URL?>/recursos/iconos/mision.svg" alt="Icono de misión">
                    <h3>Misión</h3>
                    <p>
                        Brindar servicios de calidad mediante soluciones eficientes y atención personalizada.
                    </p>
                </div>
                <div class="contenido-2122">
                    <img class="icono-2122" src="<?php echo RUTA_URL; ?>/recursos/iconos/vision.svg" alt="Icono de visión">
                    <h3>Visión</h3>
                    <p>
                        Ser una empresa reconocida por su innovación, responsabilidad y compromiso.
                    </p>
                </div>
                <div class="contenido-2123">
                    <img class="icono-2123" src="<?php echo RUTA_URL; ?>/recursos/iconos/valores.svg" alt="Icono de valores">
                    <h3>Valores</h3>
                    <p>
                        Trabajamos con honestidad, respeto, responsabilidad y orientación al cliente.
                    </p>
                </div>
            </div>
        </div>
    </div>   
    <?php
    require_once __DIR__ . '/../reutilizables/footer.php';
    ?>
    <script
        src="<?php echo RUTA_URL; ?>/code/js/vistas/nosotros.js"
    ></script>
</body>
</html>