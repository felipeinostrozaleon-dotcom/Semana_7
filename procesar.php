<?php

//Flujo: Primero se solicitan las credenciales y luego se da acceso al formulario de ingreso de pacientes.

//Se inicia la sesion
session_start();
/*
2: Identificación e integración del constructor
    Se utilizo el constructor Easy forms (su versión gratuita) junto con funciones nativas de PHP 
    para acelerar el diseño de la interfaz.
¿Cómo se logra la conexión e integración?
    1. Separación de archivos: El diseño del formulario se exporta y se vincula a este archivo (procesar.php).
    2. Controlador POST: Se usa un campo oculto ("action") para que los formularios envíen señales claras al servidor.
    3. Funciones PHP: El HTML se empaqueta en esta función para reutilizarlo y pasarle datos de la sesion activa.
*/
//Funcion para reutilizar el formulario e ingresar un nuevo paciente
function mostrarFormularioRegistro() {
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Clínica El Bienestar - Registro de pacientes</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
            .container { max-width: 600px; background: white; padding: 20px; margin: 20px auto; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
            h2 { color: #333; border-bottom: 2px solid #ccc; padding-bottom: 5px; }
            .form-group { margin-bottom: 15px; }
            label { display: block; margin-bottom: 5px; font-weight: bold; }
            input[type="text"], input[type="email"], textarea { width: 100%; padding: 8px; box-sizing: border-box; }
            input[type="radio"] { width: auto; margin-right: 5px; }
            input[type="submit"] { background-color: #28a745; color: white; padding: 10px 15px; border: none; cursor: pointer; border-radius: 3px; font-size: 16px; }
            input[type="submit"]:hover { background-color: #218838; }
            .radio-group { margin-top: 5px; }
            .welcome-bar { max-width: 600px; margin: 10px auto; text-align: right; font-size: 14px; color: #666; }
        </style>
    </head>
    <body>

        <div class="welcome-bar">
            Usuario activo: <strong><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></strong>
        </div>

        <div class="container">
            <h2>Registro de pacientes - Área de traumatología</h2>
            <form action="procesar.php" method="POST">
                <input type="hidden" name="action" value="registro">
                
                <div class="form-group">
                    <label for="nombre">Nombre:</label>
                    <input type="text" id="nombre" name="nombre" required>
                </div>
                
                <div class="form-group">
                    <label for="apellido">Apellido:</label>
                    <input type="text" id="apellido" name="apellido" required>
                </div>
                
                <div class="form-group">
                    <label for="identificacion">Identificación (RUT/Pasaporte):</label>
                    <input type="text" id="identificacion" name="identificacion" required>
                </div>
                
                <div class="form-group">
                    <label>Sexo:</label>
                    <div class="radio-group">
                        <input type="radio" id="masculino" name="sexo" value="masculino" checked> <label style="display:inline; font-weight:normal;" for="masculino">Masculino</label>
                        <input type="radio" id="femenino" name="sexo" value="femenino"> <label style="display:inline; font-weight:normal;" for="femenino">Femenino</label>
                        <input type="radio" id="otro" name="sexo" value="otro"> <label style="display:inline; font-weight:normal;" for="otro">Otro</label>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="direccion">Dirección:</label>
                    <input type="text" id="direccion" name="direccion" required>
                </div>
                
                <div class="form-group">
                    <label for="telefono">Teléfono:</label>
                    <input type="text" id="telefono" name="telefono" required>
                </div>
                
                <div class="form-group">
                    <label for="correo">Correo electrónico:</label>
                    <input type="email" id="correo" name="correo" required>
                </div>
                
                <div class="form-group">
                    <label for="motivo_consulta">Motivo de la consulta:</label>
                    <textarea id="motivo_consulta" name="motivo_consulta" rows="5" required placeholder="Describa su motivo de consulta..."></textarea>
                </div>
                
                <input type="submit" value="Registrar paciente">
            </form>
        </div>

    </body>
    </html>
    <?php
}

//Control de envio de datos por POST
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    
    $action = $_POST['action'];

    //Recargar el formulario usando la sesión ya activa
    if ($action == 'cargar_formulario') {
        if (isset($_SESSION['autenticado']) && $_SESSION['autenticado'] === true) {
            mostrarFormularioRegistro();
            exit;
        } else {
            echo "<h3>Error de seguridad: Debe autenticarse primero.</h3>";
            echo "<br><a href='index.html'>Ir al inicio</a>";
            exit;
        }
    }
    //Procesar y validar el acceso
    if ($action == 'login') {
        $usuario = $_POST['usuario'] ?? '';
        $clave = $_POST['clave'] ?? '';

        //Validaciones de longitudes y formatos de cadenas
        if (strlen($usuario) > 10 || $usuario !== strtoupper($usuario)) {
            echo "<body style='font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 40px;'>";
            echo "<div style='max-width: 600px; background: white; padding: 20px; margin: auto; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); text-align: center;'>";
            echo "<h3 style='color: #dc3545;'>Error: El usuario debe estar en mayúsculas y tener un máximo de 10 caracteres.</h3>";
            echo "<br><a href='index.html' style='color: #007bff;'>Intentar nuevamente</a>";
            echo "</div></body>";
            exit;
        } 
        
        if (strlen($clave) < 8 || $clave !== strtolower($clave)) {
            echo "<body style='font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 40px;'>";
            echo "<div style='max-width: 600px; background: white; padding: 20px; margin: auto; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); text-align: center;'>";
            echo "<h3 style='color: #dc3545;'>Error: La clave debe estar en minúsculas y tener un mínimo de 8 caracteres.</h3>";
            echo "<br><a href='index.html' style='color: #007bff;'>Intentar nuevamente</a>";
            echo "</div></body>";
            exit;
        }

        //Credenciales correctas: Se registra la sesión y se da acceso
        $_SESSION['autenticado'] = true;
        $_SESSION['usuario_nombre'] = $usuario;
        
        //Despliegue interfaz visual
        mostrarFormularioRegistro();
    }

    //Procesamiento y almacenamiento de los datos del paciente
    if ($action == 'registro') {
        //Seguridad: No se permitira el procesamiento si no se ha pasado por el login
        if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== true) {
            echo "<h3>Error de seguridad: Acción denegada. Debe autenticarse primero.</h3>";
            echo "<br><a href='index.html'>Ir al inicio</a>";
            exit;
        }

        //Lectura de datos del paciente mediante $_POST
        $nombre = $_POST['nombre'] ?? '';
        $apellido = $_POST['apellido'] ?? '';
        $identificacion = $_POST['identificacion'] ?? '';
        $sexo = $_POST['sexo'] ?? '';
        $direccion = $_POST['direccion'] ?? '';
        $telefono = $_POST['telefono'] ?? '';
        $correo = $_POST['correo'] ?? '';
        $motivo_consulta = $_POST['motivo_consulta'] ?? '';

        //Comprobante de ingreso de datos del paciente
        echo "<body style='font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 20px;'>";
        echo "<div style='max-width: 600px; background: white; padding: 20px; margin: 20px auto; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1);'>";
        echo "<h2>Clínica El Bienestar - Comprobante de registro</h2>";
        echo "<p style='color: #28a745;'><strong>Estado:</strong> Paciente registrado exitosamente.</p>";
        echo "<hr style='border: 1px solid #ccc;'>";
        echo "<p><strong>Nombre completo:</strong> " . htmlspecialchars($nombre) . " " . htmlspecialchars($apellido) . "</p>";
        echo "<p><strong>Identificación:</strong> " . htmlspecialchars($identificacion) . "</p>";
        echo "<p><strong>Sexo:</strong> " . htmlspecialchars($sexo) . "</p>";
        echo "<p><strong>Dirección:</strong> " . htmlspecialchars($direccion) . "</p>";
        echo "<p><strong>Teléfono:</strong> " . htmlspecialchars($telefono) . "</p>";
        echo "<p><strong>Correo electrónico:</strong> " . htmlspecialchars($correo) . "</p>";
        echo "<p><strong>Motivo de consulta:</strong><br>" . nl2br(htmlspecialchars($motivo_consulta)) . "</p>";
        echo "<hr style='border: 1px solid #ccc;'>";
        
        //Opción para registrar un nuevo paciente usando la misma sesion
        echo "<form action='procesar.php' method='POST' style='display:inline;'>";
        echo "  <input type='hidden' name='action' value='cargar_formulario'>";
        echo "  <input type='submit' value='Registrar otro paciente' style='background-color: #007bff; color: white; padding: 10px 15px; border: none; cursor: pointer; border-radius: 3px; font-size: 14px;'>";
        echo "</form>";
        echo "</div></body>";
    }
} else {
    //Proteccion para evitar que se pueda ejecutar directamente el archivo sin pasar por la sesion.
    echo "<h3>Error: Acceso no autorizado. Por favor inicia sesion.</h3>";
}
?>