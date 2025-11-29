<?php
include 'config.php';

$search_query = $_GET['q'] ?? '';
$results = [];

if (!empty($search_query)) {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT p.*, u.username, AVG(r.value) as avg_rating
        FROM posts p 
        LEFT JOIN users u ON p.author_id = u.id 
        LEFT JOIN ratings r ON p.id = r.post_id
        WHERE p.title LIKE ? OR p.content LIKE ?
        GROUP BY p.id 
        ORDER BY p.created_at DESC
    ");
    
    $search_term = "%$search_query%";
    $stmt->execute([$search_term, $search_term]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Поиск в блоге</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <div class="logo">Мой Блог</div>
                <ul class="nav-links">
                    <li><a href="index.php">Главная</a></li>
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
        <h1>Поиск постов</h1>
        
        <form method="GET" class="search-form">
            <input type="text" name="q" value="<?php echo htmlspecialchars($search_query); ?>" 
                   placeholder="Введите поисковый запрос..." required>
            <button type="submit" class="btn btn-primary">Найти</button>
        </form>
        
        <?php if (!empty($search_query)): ?>
            <h2>Результаты поиска для "<?php echo htmlspecialchars($search_query); ?>"</h2>
            
            <?php if (empty($results)): ?>
                <div class="card">Посты не найдены</div>
            <?php else: ?>
                <?php foreach ($results as $post): ?>
                    <div class='card'>
                        <h2 class='post-title'><a href='post.php?id=<?php echo $post['id']; ?>'><?php echo $post['title']; ?></a></h2>
                        <div class='post-meta'>
                            Автор: <?php echo $post['username']; ?> | 
                            Дата: <?php echo date('d.m.Y H:i', strtotime($post['created_at'])); ?> |
                            Рейтинг: <?php echo $post['avg_rating'] ? round($post['avg_rating'], 1) : 'Нет оценок'; ?>
                        </div>
                        <div class='post-content'><?php echo substr($post['content'], 0, 200); ?>...</div>
                        <a href='post.php?id=<?php echo $post['id']; ?>' class='btn'>Читать далее</a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</body>
</html>