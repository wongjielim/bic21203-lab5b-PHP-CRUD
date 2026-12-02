<?php
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'database.php';
$matric = $_GET['matric'] ?? '';

$sql = "SELECT * FROM users WHERE matric = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $matric);
$stmt->execute();

$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $role = $_POST['role'];

    $sql = "UPDATE users SET name = ?, role = ? WHERE matric = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $name, $role, $matric);

    if ($stmt->execute()) {
        header("Location: users.php");
        exit();
    } else {
        echo "Error updating record: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
  <head>
      <title>Update User</title>
      <link rel="stylesheet" type="text/css" href="style.css">
  </head>

  <body>
    <div class="container">
      <h2>Update User</h2>

      <form method="POST" action="">

          Matric:
          <input type="text"
                value="<?php echo $row['matric']; ?>"
                disabled>
          <br><br>

          Name:
          <input type="text"
                name="name"
                value="<?php echo $row['name']; ?>"
                required>
          <br><br>

          Access Level:
          <select name="role">
              <option value="student"
              <?php if ($row['role'] == 'student') echo 'selected'; ?>>
                  Student
              </option>

              <option value="lecturer"
              <?php if ($row['role'] == 'lecturer') echo 'selected'; ?>>
                  Lecturer
              </option>
          </select>
          <br><br>

          <input type="submit" name="update" value="Update">

      </form>
    </div>
  </body>
</html>