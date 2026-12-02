<?php
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'database.php';

$sql = "SELECT matric, name, role FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
  <head>
      <title>Users Information</title>
      <link rel="stylesheet" type="text/css" href="style.css">
  </head>

  <body>
    <div class="container" style="max-width: 900px;">
      <h2>Users Information</h2>

      <p>
        Welcome, <?php echo $_SESSION['name']; ?>
        | <a href="logout.php">Logout</a>
      </p>

      <table border="1" cellpadding="10">
        <tr>
          <th>Matric</th>
          <th>Name</th>
          <th>AccessLevel</th>
          <th>Action</th>
        </tr>

    <?php
    if ($result->num_rows > 0) {

        while ($row = $result->fetch_assoc()) {
    ?>

    <tr>
      <td><?php echo $row['matric']; ?></td>
      <td><?php echo $row['name']; ?></td>
      <td><?php echo $row['role']; ?></td>
      <td>
        <a href="update.php?matric=<?php echo $row['matric']; ?>">
          Update
        </a>

        <form method="POST" action="delete.php"
          style="display:inline;"
          onsubmit="return confirm('Are you sure you want to delete this user?');">

          <input type="hidden" name="matric"
            value="<?php echo $row['matric']; ?>">

          <button type="submit" name="delete"
                  style="border:none; background:none; color:blue;
                  text-decoration:underline; cursor:pointer;
                  font-size:inherit; padding:0;">
                Delete
          </button>
        </form>
      </td>
    </tr>

    <?php
        }
    }
    ?>
    
      </table>
    </div>
  </body>
</html>