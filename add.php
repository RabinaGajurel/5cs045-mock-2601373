<?php
require "connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bookname = $_POST['bookname'];
    echo htmlspecialchars($bookname);
}
?>
<!DOCTYPE html>
<html>
<body>

<h2>Add new book</h2>

<form method="post">
  <label for="bookname">Book name:</label><br>
  <input type="text" id="bookname" name="bookname">
 <br><br>

<br><br>
<label for="Title">Title:</label>

<select id="title" id="title">
  <option value="Networking">cisco</option>
  <option value="Hacking">ethical hack</option>
  <option value="Ai">ai learn</option>
</select>
<br><br>
<label for="page">Page:</label><br>
<input type="number" id="page" name="page" step="250">
<br><br>
<label for="submit">submit:</label><br>
<input type="submit" value="exam Book">
</form> 
</body>
</html>

