<?php
include("config/koneksi.php");
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

if (empty($username)) {
    $pesan = "<div class='alert alert-danger' role='alert'>Username kosong</div>";
} elseif (empty($password)) {
    $pesan = "<div class='alert alert-danger' role='alert'>Password kosong</div>";
} else {
    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);

    // Execute the query
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $_SESSION['username'] = $username;
        $_SESSION['password'] = $password;  // Consider not storing passwords in session
        header("Location: home.php");
        exit();
    } else {
        $pesan = "<div class='alert alert-danger' role='alert'>Login gagal. Periksa kredensial Anda.</div>";
    }

    // Close the statement
    $stmt->close();
}

// Close the connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Result</title>
    <!-- Tautan ke file CSS Bootstrap -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 50px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <?php echo $pesan; ?>
            <a href="index.php" class="btn btn-primary mt-3">Kembali ke Halaman Login</a>
        </div>
    </div>
</div>
<!-- Skrip JavaScript Bootstrap (biasanya diletakkan di akhir body) -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
