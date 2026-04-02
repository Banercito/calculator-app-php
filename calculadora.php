<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="calculator-container">
        <h1>CALCULADORA</h1>
        
        <form action="calculadora.php" method="post">
            <div class="form-group">
                <label for="numero1">Primer número:</label>
                <input type="number" step="any" id="numero1" name="numero1" placeholder="Ingresa un número" required>
            </div>
            
            <div class="form-group">
                <label for="numero2">Segundo número:</label>
                <input type="number" step="any" id="numero2" name="numero2" placeholder="Ingresa otro número" required>
            </div>
            
            <div class="form-group">
                <label>Selecciona una operación:</label>
                <div class="operations">
                    <button type="submit" name="operacion" value="suma" class="operation-btn">+</button>
                    <button type="submit" name="operacion" value="resta" class="operation-btn">-</button>
                    <button type="submit" name="operacion" value="multiplicacion" class="operation-btn">×</button>
                    <button type="submit" name="operacion" value="division" class="operation-btn">÷</button>
                </div>
            </div>
        </form>
        
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (isset($_POST['numero1']) && isset($_POST['numero2']) && isset($_POST['operacion']) &&
                is_numeric($_POST['numero1']) && is_numeric($_POST['numero2'])) {
                
                $numero1 = floatval($_POST['numero1']);
                $numero2 = floatval($_POST['numero2']);
                $operacion = $_POST['operacion'];
                $resultado = 0;
                $operador = "";
                
                switch ($operacion) {
                    case 'suma':
                        $resultado = $numero1 + $numero2;
                        $operador = "+";
                        break;
                    case 'resta':
                        $resultado = $numero1 - $numero2;
                        $operador = "-";
                        break;
                    case 'multiplicacion':
                        $resultado = $numero1 * $numero2;
                        $operador = "×";
                        break;
                    case 'division':
                        if ($numero2 != 0) {
                            $resultado = $numero1 / $numero2;
                            $operador = "÷";
                        } else {
                            echo "<div class='result error'>Error: No se puede dividir entre cero</div>";
                            break;
                        }
                        break;
                    default:
                        echo "<div class='result error'>Error: Operación no válida</div>";
                        break;
                }
                
                if ($operador) {
                    echo "<div class='result'>";
                    echo "<div class='operation'>$numero1 $operador $numero2 =</div>";
                    echo "<div class='result-value'>$resultado</div>";
                    echo "</div>";
                }
            } else {
                echo "<div class='result error'>Por favor, ingresa números válidos</div>";
            }
        }
        ?>
    </div>
</body>
</html>