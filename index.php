<?php
session_start();

// Initialize todos array in session if not exists
if (!isset($_SESSION['todos'])) {
    $_SESSION['todos'] = [];
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_todo']) && !empty($_POST['todo_text'])) {
        $todo = [
            'id' => uniqid(),
            'text' => htmlspecialchars($_POST['todo_text']),
            'completed' => false,
            'created_at' => date('Y-m-d H:i:s')
        ];
        $_SESSION['todos'][] = $todo;
    }

    if (isset($_POST['toggle_todo']) && isset($_POST['todo_id'])) {
        foreach ($_SESSION['todos'] as &$todo) {
            if ($todo['id'] === $_POST['todo_id']) {
                $todo['completed'] = !$todo['completed'];
                break;
            }
        }
    }

    if (isset($_POST['delete_todo']) && isset($_POST['todo_id'])) {
        $_SESSION['todos'] = array_filter($_SESSION['todos'], function ($todo) {
            return $todo['id'] !== $_POST['todo_id'];
        });
        $_SESSION['todos'] = array_values($_SESSION['todos']); // Re-index array
    }
}

$todos = $_SESSION['todos'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Todo List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>PHP Todo List</h1>

        <!-- Add Todo Form -->
        <form method="POST" class="add-todo-form">
            <input type="text" name="todo_text" placeholder="What needs to be done?" required maxlength="255">
            <button type="submit" name="add_todo">✨ Add Todo</button>
        </form>

        <!-- Todo List -->
        <div class="todo-list">
            <?php if (empty($todos)) : ?>
                <p class="no-todos">🎯 No todos yet. Add one above to get started!</p>
            <?php else : ?>
                <?php foreach ($todos as $todo) : ?>
                    <div class="todo-item <?php echo $todo['completed'] ? 'completed' : ''; ?>">
                        <div class="todo-content">
                            <span class="todo-text"><?php echo $todo['text']; ?></span>
                            <small class="todo-date"><?php echo $todo['created_at']; ?></small>
                        </div>
                        <div class="todo-actions">
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="todo_id" value="<?php echo $todo['id']; ?>">
                                <button type="submit" name="toggle_todo" class="toggle-btn">
                                    <?php echo $todo['completed'] ? '↩️ Undo' : '✅ Complete'; ?>
                                </button>
                            </form>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="todo_id" value="<?php echo $todo['id']; ?>">
                                <button type="submit" name="delete_todo" class="delete-btn"
                                        onclick="return confirm('Are you sure you want to delete this todo?')">🗑️ Delete</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Stats -->
        <div class="stats">
            <?php
            $completedCount = count(array_filter($todos, function ($t) {
                return $t['completed'];
            }));
            $pendingCount = count(array_filter($todos, function ($t) {
                return !$t['completed'];
            }));
            ?>
            <p>Total: <?php echo count($todos); ?> |
               Completed: <?php echo $completedCount; ?> |
               Pending: <?php echo $pendingCount; ?>
            </p>
        </div>
    </div>
</body>
</html>
