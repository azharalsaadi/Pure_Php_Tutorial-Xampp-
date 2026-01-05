<?php
// require 'config/_db.php';
require_once 'config/_db.php';

// what is your aim ? 
//retrice all todos and display it in the html
// Fetch all todos from database 
$stmt =  $pdo->query("SELECT * FROM todos ORDER BY created_at DESC");
$todos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="ar" dir="rtl">


<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/css/bootstrap.min.css" integrity="sha512-2bBQCjcnw658Lho4nlXJcc6WkV/UxpE/sAokbXPxQNGqmNdQrWqtw26Ns9kFF/yG792pKR1Sx8/Y1Lf1XN4GKA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="static/index.css">

  <title>Todo</title>
</head>

<body>
  <div class="container rtl">
  <h1 class="text-center">Todo</h1>

  <div class="todo-card">
    <div class="todo-header">
      <p class="todo-sub">رتّب مهامك بسهولة ✅</p>
    </div>

    <form action="create.php" method="POST" class="todo-form">
      <input type="text" name="title" placeholder="اكتب مهمتك هنا..." required>
      <button type="submit" class="btn-add">+ Add</button>
    </form>

    <ul class="todo-list">
      <?php if (empty($todos)): ?>
        <li class="empty">لا توجد مهام الآن… أضف مهمة بالأعلى 👆</li>
      <?php else: ?>
        <?php foreach ($todos as $todo): ?>
          <li class="todo-item <?= $todo['is_completed'] ? 'completed' : '' ?>">
            <p class="todo-title"><?= htmlspecialchars($todo['title']) ?></p>

            <div class="todo-meta">
              <a class="btn btn-success" href="complete.php?id=<?= $todo['id'] ?>">
                <?= $todo['is_completed'] ? '↩️ Undo' : '✅ Done' ?>
              </a>

              <a class="btn btn-warning" href="edit.php?id=<?= $todo['id'] ?>">✏️ Edit</a>

              <a class="btn btn-danger"
                 href="delete.php?id=<?= $todo['id'] ?>"
                 onclick="return confirm('Delete this task?')">
                 🗑️ Delete
              </a>
            </div>
          </li>
        <?php endforeach; ?>
      <?php endif; ?>
    </ul>
  </div>
</div>







  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/js/bootstrap.min.js" integrity="sha512-nKXmKvJyiGQy343jatQlzDprflyB5c+tKCzGP3Uq67v+lmzfnZUi/ZT+fc6ITZfSC5HhaBKUIvr/nTLCV+7F+Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</body>

</html>