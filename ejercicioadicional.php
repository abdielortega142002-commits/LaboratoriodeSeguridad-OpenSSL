<?php
// Inicializamos variables para evitar errores en la vista
$iv_hex = "";
$cifrado = "";
$descifrado = "";
$error = "";
$procesado = false;

// 2. Procesamiento Seguro: Verificar si el formulario fue enviado por POST 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mensaje = $_POST['mensaje'] ?? '';
    $clave_usuario = $_POST['clave'] ?? '';

    // Validar que los campos no estén vacíos 
    if (empty($mensaje) || empty($clave_usuario)) {
        $error = "Por favor, completa ambos campos.";
    } else {
        // Normalizar la clave a exactamente 16 caracteres (rellenando con '0' o truncando) 
        $clave_16 = str_pad(substr($clave_usuario, 0, 16), 16, '0');

        // 3. Bloque Criptográfico [cite: 164]
        $metodo = "AES-128-CBC";
        $iv_length = openssl_cipher_iv_length($metodo);
        
        // Generar un Vector de Inicialización (IV) dinámico [cite: 165]
        $iv = openssl_random_pseudo_bytes($iv_length);
        
        // Cifrar el mensaje [cite: 165]
        // Nota: openssl_encrypt devuelve Base64 por defecto cuando el 4to parámetro es 0 [cite: 169]
        $cifrado = openssl_encrypt($mensaje, $metodo, $clave_16, 0, $iv);
        
        // Descifrar inmediatamente en el mismo hilo [cite: 165]
        $descifrado = openssl_decrypt($cifrado, $metodo, $clave_16, 0, $iv);

        // Convertir el IV a formato hexadecimal para mostrarlo [cite: 168]
        $iv_hex = bin2hex($iv);
        
        $procesado = true;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Laboratorio OpenSSL - Cifrado AES</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .contenedor { max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ccc; border-radius: 8px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        textarea, input[type="text"] { width: 100%; padding: 8px; box-sizing: border-box; }
        .btn { padding: 10px 15px; background-color: #007BFF; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .btn:hover { background-color: #0056b3; }
        .resultados { margin-top: 20px; padding: 15px; background-color: #f9f9f9; border-left: 4px solid #28a745; }
        .error { color: red; font-weight: bold; }
        .bloque-info { margin-bottom: 10px; word-wrap: break-word; }
    </style>
</head>
<body>

<div class="contenedor">
    <h2>Cifrado Simétrico con AES-128-CBC</h2>
    
    <?php if (!empty($error)): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        
        <div class="form-group">
            <label for="mensaje">Mensaje en Claro:</label>
            <textarea id="mensaje" name="mensaje" rows="4" required><?php echo isset($_POST['mensaje']) ? htmlspecialchars($_POST['mensaje']) : ''; ?></textarea>
        </div>

        <div class="form-group">
            <label for="clave">Clave Secreta Compartida:</label>
            <input type="text" id="clave" name="clave" required value="<?php echo isset($_POST['clave']) ? htmlspecialchars($_POST['clave']) : ''; ?>">
        </div>

        <button type="submit" class="btn">Procesar Cifrado</button>
    </form>

    <?php if ($procesado): ?>
        <div class="resultados">
            <h3>Resultados del Procesamiento:</h3>
            
            <div class="bloque-info">
                <strong>Vector de Inicialización (IV) - Hexadecimal:</strong><br>
                <code><?php echo $iv_hex; ?></code>
            </div>

            <div class="bloque-info">
                <strong>Texto Cifrado (Base64):</strong><br>
                <code><?php echo $cifrado; ?></code>
            </div>

            <div class="bloque-info">
                <strong>Resultado del Descifrado:</strong><br>
                <code><?php echo htmlspecialchars($descifrado); ?></code>
            </div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>