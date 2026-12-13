<!DOCTYPE html>
<html lang="en">
<head><title>Greeting</title></head>
<body>
  <h1>Welcome</h1>
  <p>Today is <?= date('l, j F Y', strtotime('2026-12-25')) ?>.</p>
  <p><?php echo 'This line was written by PHP.'; ?></p>
</body>
</html>
