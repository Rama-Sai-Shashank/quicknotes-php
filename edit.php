<?php
require 'db.php';

$id = $_GET['id'] ?? null;
if (!$id || !ctype_digit($id)) {
    header("Location: index.php");
    exit;
}

// Fetch single note
$stmt = $conn->prepare("SELECT id, title, content FROM notes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$note = $result->fetch_assoc();

if (!$note) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Note - QuickNotes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app-shell">
    <header class="app-header">
        <div class="app-header-inner">
            <div>
                <div class="app-title">QuickNotes</div>
                <div class="app-subtitle">Edit note</div>
            </div>
            <div class="app-badge">PHP + MySQL</div>
        </div>
    </header>

    <main class="app-main">
        <div class="container">
            <section class="card">
                <div class="card-header">
                    <div class="card-title">Update your note</div>
                </div>

                <form action="update.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $note['id']; ?>">

                    <label for="title">Title</label>
                    <input type="text" name="title" id="title"
                           value="<?php echo htmlspecialchars($note['title']); ?>"
                           required maxlength="255">

                    <label for="content">Content</label>
                    <textarea name="content" id="content" rows="4" required><?php
                        echo htmlspecialchars($note['content']);
                    ?></textarea>

                    <button type="submit">Save changes</button>
                    <a class="btn btn-secondary" href="index.php">Back to notes</a>
                </form>
            </section>
        </div>
    </main>

    <footer class="app-footer">
        QuickNotes • Edit mode
    </footer>
</div>
</body>
</html>
