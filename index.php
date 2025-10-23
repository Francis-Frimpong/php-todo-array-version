<?php
  session_start();

  $error = '';
  if(!isset($_SESSION['todos'])){
    $_SESSION['todos'] = [];
  }

  if(isset($_POST['submit'])){
    $items = $_POST['todo'];

    if(empty($items)){
      $error = 'please enter an item.';
    }
    else{
       array_push($_SESSION['todos'], $items);
  
    }
    
    
  }

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Simple Todo List</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="todo-container">
    <h2>My Todo List ✅</h2>

    <form action="index.php" class="input-group" method="POST">
      <input type="text" id="todo-input" name="todo" placeholder="Enter task...">
      <button name="submit" class="add-btn">Add</button>
    </form>

    <ul class="todo-list">
      <!-- Example Task (will be dynamic later with PHP/JS) -->
       <?php foreach($_SESSION['todos'] AS $todo): ?>
        <li class="todo-item">
          <!-- <input type="checkbox"> -->
          <span><?php echo htmlspecialchars($todo)?></span>
          <button class="delete-btn">X</button>
        </li>

        <?php endforeach; ?>
    </ul>
  </div>

</body>
</html>
