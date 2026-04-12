<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Calculadora Científica PHP</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="calculator">

<form method="post">
    <input type="text" name="pantalla" id="pantalla" readonly 
    value="<?php echo $_POST['pantalla'] ?? ''; ?>">

    <div class="buttons">

        <!-- CIENTÍFICOS -->
        <button type="button" onclick="agregar('sin(')">sin</button>
        <button type="button" onclick="agregar('cos(')">cos</button>
        <button type="button" onclick="agregar('tan(')">tan</button>
        <button type="button" onclick="agregar('log(')">log</button>

        <button type="button" onclick="agregar('sqrt(')">√</button>
        <button type="button" onclick="agregar('pow(')">xʸ</button>
        <button type="button" onclick="agregar('pi()')">π</button>
        <button type="button" onclick="agregar('exp(1)')">e</button>

        <!-- NÚMEROS -->
        <button type="button" onclick="agregar('7')">7</button>
        <button type="button" onclick="agregar('8')">8</button>
        <button type="button" onclick="agregar('9')">9</button>
        <button type="button" onclick="agregar('/')">÷</button>

        <button type="button" onclick="agregar('4')">4</button>
        <button type="button" onclick="agregar('5')">5</button>
        <button type="button" onclick="agregar('6')">6</button>
        <button type="button" onclick="agregar('*')">×</button>

        <button type="button" onclick="agregar('1')">1</button>
        <button type="button" onclick="agregar('2')">2</button>
        <button type="button" onclick="agregar('3')">3</button>
        <button type="button" onclick="agregar('-')">-</button>

        <button type="button" onclick="agregar('0')">0</button>
        <button type="button" onclick="agregar('.')">.</button>
        <button type="submit" name="operacion" value="igual">=</button>
        <button type="button" onclick="agregar('+')">+</button>

        <button type="button" onclick="limpiar()" class="clear">C</button>

    </div>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $expresion = $_POST['pantalla'];

    try {
        // 🔒 Seguridad básica (evitar código peligroso)
        if (preg_match('/[^0-9\+\-\*\/\.\(\),a-z]/i', $expresion)) {
            throw new Exception("Expresión inválida");
        }

        // Evaluar expresión
        $resultado = eval("return $expresion;");

        echo "<div class='resultado'>$resultado</div>";

    } catch (Throwable $e) {
        echo "<div class='resultado error'>Error</div>";
    }
}
?>

</div>

<script>
function agregar(valor) {
    let pantalla = document.getElementById("pantalla");

    // 👉 CASO RAÍZ
    if (valor === "sqrt(") {
        let current = pantalla.value;

        // Buscar el último número
        let match = current.match(/(\d+(\.\d+)?)$/);

        if (match) {
            let numero = match[0];
            let nuevo = current.replace(numero, `sqrt(${numero})`);
            pantalla.value = nuevo;
        } else {
            pantalla.value += "sqrt(";
        }

    } else {
        pantalla.value += valor;
    }
}

function limpiar() {
    document.getElementById("pantalla").value = "";
}
</script>

</body>
</html>