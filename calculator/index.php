<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/styles.css">
    <title>Calculator</title>
</head>
<body>
    <form class="calculator-form" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
        <input class="input-number1" type="number" name="num1" placeholder="First Number" required>

        <select name="operator" required>
            <option value="add">+</option>
            <option value="subtract">-</option>
            <option value="multiply">*</option>
            <option value="divide">/</option>
        </select>
        <input class="input-number2" type="number" name="num2" placeholder="Second Number" required>
        <button type="submit">Calculate</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST"){
        $num1 = filter_input(INPUT_POST, 'num1', FILTER_SANITIZE_NUMBER_FLOAT);
        $num2 = filter_input(INPUT_POST, 'num2', FILTER_SANITIZE_NUMBER_FLOAT);
        $operator = htmlspecialchars($_POST['operator']);
        

        //Error Handlers
        $errors = false;
        $result = null;

        if ($num1 === null || $num1 === '' || $num2 === null || $num2 === '' || $operator === null || $operator === '') {
            echo "<p class='error'>Error: All fields are required.</p>";
            $errors = true;
        }

        if (!$errors && (!is_numeric($num1) || !is_numeric($num2))) {
            echo "<p class='error'>Error: Inputs must be numeric.</p>";
            $errors = true;
        }

       
        
        //Calculation
        if(!$errors) {
            // ensure numeric types for calculation
            $num1 = (float)$num1;
            $num2 = (float)$num2;

            switch ($operator) {
            case "add":
                $result = $num1 + $num2;
                break;
            case "subtract":
                $result = $num1 - $num2;
                break;
            case "multiply":
                $result = $num1 * $num2;
                break;
            case "divide":
                if ($num2 != 0) {
                    $result = $num1 / $num2;
                } else {
                    echo "<p class='error'>Error: Division by zero is not allowed.</p>";
                    $errors = true;
                }
                break;
            default:
                echo "<p class='error'>Error: Invalid operator.</p>";
                $errors = true;
        }
        }
     

        if (!$errors && $result !== null) {
            echo "<p class='result'>Result: " . $result . "</p>";
        }
        
    }
    ?>
</body>
</html>