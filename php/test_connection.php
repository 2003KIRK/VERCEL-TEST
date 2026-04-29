<?php
echo "<h2>PHP Test</h2>";
echo "PHP is working!<br>";
echo "Request method: " . $_SERVER['REQUEST_METHOD'] . "<br>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "POST data received:<br>";
    print_r($_POST);
} else {
    echo "Send a POST request to test.";
}
?>
<form method="post">
    <button type="submit">Send POST Request</button>
</form>