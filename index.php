<?php
require 'db.php';

// Fetch all notes
$stmt = $conn->prepare("SELECT id, title, content, created_at FROM notes ORDER BY created_at DESC");
$stmt->execute();
$result = $stmt->get_result();
$notes = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>QuickNotes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app-shell">
    <header class="app-header">
        <div class="app-header-inner">
            <div>
                <div class="app-title">QuickNotes</div>
                <div class="app-subtitle">Lightweight PHP + MySQL notes app</div>
            </div>
            <div class="app-badge">Built by Rama Sai Shashank</div>
        </div>
    </header>

    <main class="app-main">
        <div class="container">

            <!-- Add Note Card -->
            <section class="card">
                <div class="card-header">
                    <div>
                        <div class="card-title">Add a new note</div>
                        <div class="card-subtitle">Capture quick thoughts, ideas, or todos.</div>
                    </div>
                </div>

                <form action="create.php" method="POST">
                    <label for="title">Title</label>
                    <input type="text" name="title" id="title"
                           placeholder="e.g., Interview prep, Today’s tasks..."
                           required maxlength="255">

                    <label for="content">Content</label>
                    <textarea name="content" id="content" rows="4"
                              placeholder="Write your note here..." required></textarea>

                    <button type="submit">Save note</button>
                </form>
            </section>

            <!-- Notes List Card -->
            <section class="card">
                <div class="card-header notes-header">
                    <div class="card-title">Your notes</div>
                    <div class="notes-count">
                        <?php echo count($notes); ?> note<?php echo count($notes) !== 1 ? 's' : ''; ?>
                    </div>
                </div>

                <?php if (empty($notes)): ?>
                    <div class="empty-state">
                        No notes yet. Start by adding your first note above.
                    </div>
                <?php else: ?>
                    <div class="notes-grid">
                        <?php foreach ($notes as $note): ?>
                            <div class="note-card">
                                <div class="note-header">
                                    <p class="note-title">
                                        <?php echo htmlspecialchars($note['title']); ?>
                                    </p>
                                    <span class="note-meta">
                                        <?php echo date("d M Y, H:i", strtotime($note['created_at'])); ?>
                                    </span>
                                </div>
                                <div class="note-content">
                                    <?php echo nl2br(htmlspecialchars($note['content'])); ?>
                                </div>
                                <div class="actions">
                                    <a class="btn" href="edit.php?id=<?php echo $note['id']; ?>">Edit</a>
                                    <a class="btn btn-danger"
                                       href="delete.php?id=<?php echo $note['id']; ?>"
                                       onclick="return confirm('Delete this note?');">Delete</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

        </div>
    </main>

    <footer class="app-footer">
        QuickNotes • PHP + MySQL • Local build for learning and portfolio
    </footer>
</div>
</body>
</html>
