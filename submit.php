<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $message = htmlspecialchars(trim($_POST['message']));

    $csvFile = fopen("data.csv", "a");
    fputcsv($csvFile, [$name, $email, $message, date("Y-m-d H:i:s")]);
    fclose($csvFile);

    $jsonFile = "data.json";
    $data = [];
    if (file_exists($jsonFile)) {
        $jsonData = file_get_contents($jsonFile);
        $data = json_decode($jsonData, true);
    }
    $data[] = ["name" => $name, "email" => $email, "message" => $message, "datetime" => date("Y-m-d H:i:s")];
    file_put_contents($jsonFile, json_encode($data, JSON_PRETTY_PRINT));

    echo "<h3>Thank you, $name. Your data has been saved successfully.</h3>";
    echo "<a href='form.html'>Submit another response</a><br>";
    echo "<a href='display.php'>View Submitted Data</a>";
} else {
    echo "Invalid request method.";
}
?>
