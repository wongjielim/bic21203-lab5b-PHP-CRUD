<?php
include 'database.php';

if (isset($_POST['submit'])) {

    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $sql = "INSERT INTO users (matric, name, password, role)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $matric, $name, $password, $role);

    if ($stmt->execute()) {
        echo "Registration successful!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
  <head>
      <title>Registration</title>
      <link rel="stylesheet" type="text/css" href="style.css">
  </head>
  
  <body>
    <div class="container">
        <h2>Registration</h2>

        <form method="POST" action="">
            Matric:
            <input type="text" name="matric" required>
            <br><br>

            Name:
            <input type="text" name="name" required>
            <br><br>

            Password:
            <input type="password" name="password" required>
            <br><br>

            Role:
            <select name="role" required>
                <option value="">Please select</option>
                <option value="student">Student</option>
                <option value="lecturer">Lecturer</option>
            </select>
            <br><br>

            <input type="submit" name="submit" value="Submit">
        </form>
    </div>
  </body>
</html>