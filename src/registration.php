<!-- src/registration.php -->
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Register</title></head>
<body>
  <h2>Register</h2>
  <form method="post" action="register.php">
    First name: <input name="first" required><br>
    Last name: <input name="last" required><br>
    Gender:
      <select name="gender">
        <option>Male</option><option>Female</option>
      </select><br>
    Email: <input name="email" type="email" required><br>
    Password: <input name="password" type="password" required><br>
    <button type="submit">Register</button>
  </form>
</body>
</html>

