<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <h1 class="title">Text Checker</h1>
  <div class="container">

    <div class="inner-1">
      <div class="form-cont">
        <form action="index.php" method="POST">
          <textarea name="text" id="text"></textarea><br>
          <div class="btn">
            <input type="submit" value="Submit" name="submit">
            <input type="submit" value="Replace">
          </div>
        </form>
      </div>
      <div class="text-cont">
        <div class="text">
          <?php include 'checker.php'; ?>
        </div>
      </div>
    </div>
  </div>


</body>

</html>