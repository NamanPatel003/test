<?php
$names = array("Rock", "Paper", "Scissors");
$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $human = isset($_POST["human"]) ? (int) $_POST["human"] : -1;
    $computer = rand(0, 2);
    if ($human == -1) {
        $result = "Please select a move.";
    } else {
        $result = "You chose {$names[$human]}, Computer chose {$names[$computer]}. ";
        if ($human == $computer) {
            $result .= "It's a tie!";
        } elseif (($human + 1) % 3 == $computer) {
            $result .= "You lose!";
        } else {
            $result .= "You win!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Rock Paper Scissors 73782daa</title>
</head>
<body>
    <h1>Rock Paper Scissors</h1>
    <form method="post">
        <select name="human">
            <option value="-1">-- Choose --</option>
            <option value="0">Rock</option>
            <option value="1">Paper</option>
            <option value="2">Scissors</option>
        </select>
        <input type="submit" value="Play">
    </form>
    <p>
        <?php echo htmlspecialchars($result); ?>
    </p>
</body>
</html>
