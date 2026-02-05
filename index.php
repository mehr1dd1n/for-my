<?php
$todoFile = 'todo.json';
$todos = [];

if (file_exists($todoFile)) {
    $todos = json_decode(file_get_contents($todoFile), true);
    if (!is_array($todos)) $todos = [];
}


if (isset($_POST['action']) && $_POST['action'] === 'add' && !empty(trim($_POST['task']))) {
    $newTask = trim($_POST['task']);
    $todos[] = [
        'id' => time(), 
        'task' => htmlspecialchars($newTask), 
        'done' => false
    ];
    file_put_contents($todoFile, json_encode($todos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

if (isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    $todos = array_filter($todos, function($item) use ($id) {
        return $item['id'] !== $id;
    });
    $todos = array_values($todos); 
    file_put_contents($todoFile, json_encode($todos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

if (isset($_POST['action']) && $_POST['action'] === 'toggle' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    foreach ($todos as &$item) {
        if ($item['id'] === $id) {
            $item['done'] = !$item['done'];
            break;
        }
    }
    file_put_contents($todoFile, json_encode($todos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oddiy Todo List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #333;
        }
        form {
            display: flex;
            margin-bottom: 30px;
        }
        input[type="text"] {
            flex: 1;
            padding: 12px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 8px 0 0 8px;
        }
        button {
            padding: 12px 20px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 0 8px 8px 0;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #0056b3;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        li {
            display: flex;
            align-items: center;
            padding: 12px;
            background: #f8f9fa;
            margin-bottom: 8px;
            border-radius: 8px;
        }
        li.done {
            background: #e9f7ef;
            text-decoration: line-through;
            color: #666;
        }
        .task-text {
            flex: 1;
        }
        .delete-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            margin-left: 10px;
        }
        .toggle-btn {
            background: #28a745;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Mening Vazifalarim</h1>
        
        <form method="POST">
            <input type="text" name="task" placeholder="Yangi vazifa kiriting..." required autofocus>
            <input type="hidden" name="action" value="add">
            <button type="submit">Qo‘shish</button>
        </form>

        <ul>
            <?php if (empty($todos)): ?>
                <li style="text-align:center; color:#999;">Hozircha vazifa yo‘q. Yangisini qo‘shing! 😊</li>
            <?php else: ?>
                <?php foreach ($todos as $item): ?>
                    <li class="<?= $item['done'] ? 'done' : '' ?>">
                        <span class="task-text"><?= $item['task'] ?></span>
                        
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                            <input type="hidden" name="action" value="toggle">
                            <button type="submit" class="toggle-btn">
                                <?= $item['done'] ? 'Qaytarish' : 'Bajarildi' ?>
                            </button>
                        </form>
                        
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                            <input type="hidden" name="action" value="delete">
                            <button type="submit" class="delete-btn" onclick="return confirm('O‘chirilsinmi?')">O‘chirish</button>
                        </form>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
</body>
</html>
