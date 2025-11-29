<?php
include 'config.php';

$post_id = $_GET['id'] ?? 0;

$db = getDB();

$stmt = $db->prepare("
    SELECT p.*, u.username, AVG(r.value) as avg_rating
    FROM posts p 
    LEFT JOIN users u ON p.author_id = u.id 
    LEFT JOIN ratings r ON p.id = r.post_id
    WHERE p.id = ?
    GROUP BY p.id
");
$stmt->execute([$post_id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    die("Пост не найден");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'])) {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
    
    $content = trim($_POST['content']);
    if (!empty($content)) {
        $stmt = $db->prepare("INSERT INTO comments (content, author_id, post_id) VALUES (?, ?, ?)");
        $stmt->execute([$content, getCurrentUser(), $post_id]);
        header("Location: post.php?id=$post_id");
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rating'])) {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
    
    $rating_value = (int)$_POST['rating_value'];
    if ($rating_value >= 1 && $rating_value <= 5) {
        $stmt = $db->prepare("SELECT id FROM ratings WHERE author_id = ? AND post_id = ?");
        $stmt->execute([getCurrentUser(), $post_id]);
        
        if ($stmt->fetch()) {
            $stmt = $db->prepare("UPDATE ratings SET value = ? WHERE author_id = ? AND post_id = ?");
            $stmt->execute([$rating_value, getCurrentUser(), $post_id]);
        } else {
            $stmt = $db->prepare("INSERT INTO ratings (value, author_id, post_id) VALUES (?, ?, ?)");
            $stmt->execute([$rating_value, getCurrentUser(), $post_id]);
        }
        header("Location: post.php?id=$post_id");
        exit;
    }
}

$stmt = $db->prepare("
    SELECT c.*, u.username 
    FROM comments c 
    LEFT JOIN users u ON c.author_id = u.id 
    WHERE c.post_id = ? 
    ORDER BY c.created_at ASC
");
$stmt->execute([$post_id]);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

$user_rating = 0;
if (isLoggedIn()) {
    $stmt = $db->prepare("SELECT value FROM ratings WHERE author_id = ? AND post_id = ?");
    $stmt->execute([getCurrentUser(), $post_id]);
    $user_rating_data = $stmt->fetch(PDO::FETCH_ASSOC);
    $user_rating = $user_rating_data ? $user_rating_data['value'] : 0;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $post['title']; ?></title>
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
                    <?php if (isLoggedIn()): ?>
                        <li><a href="create_post.php">Создать пост</a></li>
                        <li><a href="logout.php">Выйти (<?php echo getUsername(); ?>)</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Войти</a></li>
                        <li><a href="register.php">Регистрация</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="card">
            <h1 class="post-title"><?php echo $post['title']; ?></h1>
            <div class="post-meta">
                Автор: <?php echo $post['username']; ?> | 
                Дата: <?php echo date('d.m.Y H:i', strtotime($post['created_at'])); ?> |
                Средний рейтинг: <?php echo $post['avg_rating'] ? round($post['avg_rating'], 1) : 'Нет оценок'; ?>
            </div>
            <div class="post-content">
                <?php echo nl2br(htmlspecialchars($post['content'])); ?>
            </div>
        </div>

        <?php if (isLoggedIn()): ?>
        <div class="card">
            <h3>Оцените пост</h3>
            <form method="POST" class="rating">
                <input type="hidden" name="rating" value="1">
                <div class="rating-stars">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <button type="submit" name="rating_value" value="<?php echo $i; ?>" 
                                class="star <?php echo $i <= $user_rating ? 'active' : ''; ?>"
                                style="background: none; border: none; font-size: 2rem;">
                            ★
                        </button>
                    <?php endfor; ?>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <div class="card comments">
            <h3>Комментарии (<?php echo count($comments); ?>)</h3>
            
            <?php if (isLoggedIn()): ?>
            <form method="POST" style="margin-bottom: 2rem;">
                <input type="hidden" name="comment" value="1">
                <div class="form-group">
                    <label for="content">Добавить комментарий:</label>
                    <textarea id="content" name="content" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Отправить</button>
            </form>
            <?php else: ?>
            <p><a href="login.php">Войдите</a>, чтобы оставить комментарий</p>
            <?php endif; ?>
            
            <?php foreach ($comments as $comment): ?>
                <div class="comment">
                    <div class="comment-meta">
                        <?php echo $comment['username']; ?> - 
                        <?php echo date('d.m.Y H:i', strtotime($comment['created_at'])); ?>
                    </div>
                    <div class="comment-content"><?php echo nl2br(htmlspecialchars($comment['content'])); ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>