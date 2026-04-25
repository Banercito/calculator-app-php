<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Calculadora Científica</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="calculator">
  <form method="post">

    <input type="text" name="pantalla" id="pantalla" readonly
      value="<?php echo htmlspecialchars($_POST['pantalla'] ?? ''); ?>">

    <div class="buttons">

      <!-- FILA 1 -->
      <button type="button" onclick="agregar('sin(')">sin</button>
      <button type="button" onclick="agregar('cos(')">cos</button>
      <button type="button" onclick="agregar('tan(')">tan</button>
      <button type="button" onclick="agregar('log(')">log</button>

      <!-- FILA 2 -->
      <button type="button" onclick="agregar('(')">(</button>
      <button type="button" onclick="agregar(')')">)</button>
      <button type="button" onclick="agregar('sqrt(')">√</button>
      <button type="button" onclick="agregar('pow(')">xʸ</button>

      <!-- FILA 3 -->
      <button type="button" onclick="agregar(String(Math.PI))">π</button>
      <button type="button" onclick="agregar(String(Math.E))">e</button>
      <button class="operator" type="button" onclick="borrarUno()">←</button>
      <button class="clear" type="button" onclick="limpiar()">C</button>

      <!-- FILA 4 -->
      <button type="button" onclick="agregar('7')">7</button>
      <button type="button" onclick="agregar('8')">8</button>
      <button type="button" onclick="agregar('9')">9</button>
      <button class="operator" type="button" onclick="agregar('/')">÷</button>

      <!-- FILA 5 -->
      <button type="button" onclick="agregar('4')">4</button>
      <button type="button" onclick="agregar('5')">5</button>
      <button type="button" onclick="agregar('6')">6</button>
      <button class="operator" type="button" onclick="agregar('*')">×</button>

      <!-- FILA 6 -->
      <button type="button" onclick="agregar('1')">1</button>
      <button type="button" onclick="agregar('2')">2</button>
      <button type="button" onclick="agregar('3')">3</button>
      <button class="operator" type="button" onclick="agregar('-')">-</button>

      <!-- FILA 7 -->
      <button type="button" onclick="agregar('0')">0</button>
      <button type="button" onclick="agregar('.')">.</button>
      <button class="equal operator" type="submit" name="operacion" value="igual">=</button>
      <button class="operator" type="button" onclick="agregar('+')">+</button>

    </div>
  </form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['operacion'])) {
    $expresion = $_POST['pantalla'];

    $expresion = str_replace('π', M_PI, $expresion);
    $expresion = str_replace('e', M_E, $expresion);

    try {
        if (preg_match('/[^0-9\+\-\*\/\.\(\),a-z\_]/i', $expresion)) {
            throw new Exception("Expresión inválida");
        }

        $expresion = preg_replace('/\blog\(/', 'log10(', $expresion);

        // Trigonometría en grados
        $expresion = preg_replace('/sin\((.*?)\)/', 'sin(deg2rad($1))', $expresion);
        $expresion = preg_replace('/cos\((.*?)\)/', 'cos(deg2rad($1))', $expresion);
        $expresion = preg_replace('/tan\((.*?)\)/', 'tan(deg2rad($1))', $expresion);

        // Balancear paréntesis
        $abiertos = substr_count($expresion, '(');
        $cerrados = substr_count($expresion, ')');
        $expresion .= str_repeat(')', $abiertos - $cerrados);

        $resultado = eval("return (float)($expresion);");

        if ($resultado === false || is_nan($resultado) || is_infinite($resultado)) {
            throw new Exception("Resultado inválido");
        }

        $resultado = rtrim(rtrim(number_format($resultado, 10, '.', ''), '0'), '.');

        echo "<div class='resultado'>= $resultado</div>";

    } catch (Throwable $e) {
        echo "<div class='resultado error'>Error en la expresión</div>";
    }
}
?>

</div>

<script>
function agregar(valor) {
  let pantalla = document.getElementById("pantalla");
  let actual = pantalla.value;

  if ((valor.includes("(")) && /\d$/.test(actual)) {
    pantalla.value += "*" + valor;
  } else {
    pantalla.value += valor;
  }
}

function limpiar() {
  document.getElementById("pantalla").value = "";
}

function borrarUno() {
  let pantalla = document.getElementById("pantalla");
  pantalla.value = pantalla.value.slice(0, -1);
}
</script>

</body>
</html>