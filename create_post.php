<?php
include 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    
    $errors = [];
    
    if (empty($title)) {
        $errors[] = "Заголовок не может быть пустым";
    }
    
    if (empty($content)) {
        $errors[] = "Содержание не может быть пустым";
    }
    
    if (empty($errors)) {
        $db = getDB();
        $stmt = $db->prepare("INSERT INTO posts (title, content, author_id) VALUES (?, ?, ?)");
        
        if ($stmt->execute([$title, $content, getCurrentUser()])) {
            header('Location: index.php');
            exit;
        } else {
            $errors[] = "Ошибка при создании поста";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Создать пост</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <div class="logo">Мой Блог</div>
                <ul class="nav-links">
                    <li><a href="index.php">Главная</a></li>
                    <li><a href="search.php">Поиск</a></li>
                    <li><a href="logout.php">Выйти (<?php echo getUsername(); ?>)</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="card">
            <h1>Создать новый пост</h1>
            
            <?php if (!empty($errors)): ?>
                <?php foreach ($errors as $error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endforeach; ?>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="title">Заголовок:</label>
                    <input type="text" id="title" name="title" required>
                </div>
                
                <div class="form-group">
                    <label for="content">Содержание:</label>
                    <textarea id="content" name="content" rows="10" required></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Создать пост</button>
                <a href="index.php" class="btn">Отмена</a>
            </form>
        </div>
    </main>
</body>
</html>
