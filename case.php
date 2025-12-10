<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Swicth Case</title>
</head>
<body>
    <form action="case.php" method="post">
        <label for="ch">Enter any character:</label><br>
        <input type="text" name='ch'>
        <br>
        <button>Enter</button>
    </form>
</body>
</html>
<?php
    $ch = $_POST['ch'];
    switch($ch)
    {
    case 'a':
        case 'e':
            case 'i':
                case 'o':
                    case 'u':
    case 'A':
        case 'E':
            case 'I':
                case 'O':
                    case 'U':
                        echo"Vowel";
                        break;
   default:
   echo"Consonant";
   }
?>