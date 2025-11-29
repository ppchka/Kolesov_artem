<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Блог - Главная</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <div class="logo">Сайт</div>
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
        <h1>Последние посты</h1>
        
        <?php
        $db = getDB();
        
        $stmt = $db->query("
            SELECT p.*, u.username, 
                   AVG(r.value) as avg_rating,
                   COUNT(DISTINCT c.id) as comments_count
            FROM posts p 
            LEFT JOIN users u ON p.author_id = u.id 
            LEFT JOIN ratings r ON p.id = r.post_id
            LEFT JOIN comments c ON p.id = c.post_id
            GROUP BY p.id 
            ORDER BY p.created_at DESC
        ");
        
        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($posts)) {
            echo '<div class="card">Пока нет постов</div>';
        } else {
            foreach ($posts as $post) {
                $avg_rating = $post['avg_rating'] ? round($post['avg_rating'], 1) : 'Нет оценок';
                echo "
                <div class='card'>
                    <h2 class='post-title'><a href='post.php?id={$post['id']}'>{$post['title']}</a></h2>
                    <div class='post-meta'>
                        Автор: {$post['username']} | 
                        Дата: " . date('d.m.Y H:i', strtotime($post['created_at'])) . " |
                        Рейтинг: {$avg_rating} | 
                        Комментарии: {$post['comments_count']}
                    </div>
                    <div class='post-content'>" . substr($post['content'], 0, 200) . "...</div>
                    <a href='post.php?id={$post['id']}' class='btn'>Читать далее</a>
                </div>
                ";
            }
        }
        ?>
    </main>
</body>
</html>