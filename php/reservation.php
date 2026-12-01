
<?php
$host = "localhost";
$dbname = "mama_njeri_kitchen";
$username = "root";
$password = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $date = $_POST["date"] ?? "";
    $time = $_POST["time"] ?? "";
    $guests = (int)($_POST["guests"] ?? 0);

    if (
        $name === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $phone === "" ||
        $date === "" ||
        $time === "" ||
        $guests < 1 ||
        $guests > 20
    ) {
        exit("Please enter valid reservation details.");
    }

    try {
        $pdo = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $username,
            $password
        );

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "INSERT INTO reservations
                (name, email, phone, reservation_date, reservation_time, guests)
                VALUES
                (:name, :email, :phone, :date, :time, :guests)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ":name" => $name,
            ":email" => $email,
            ":phone" => $phone,
            ":date" => $date,
            ":time" => $time,
            ":guests" => $guests
        ]);

        echo "Your reservation has been submitted successfully!";

    } catch (PDOException $e) {
        echo "Unable to save your reservation. Please try again.";
    }
} else {
    echo "Invalid request.";
}
?>
