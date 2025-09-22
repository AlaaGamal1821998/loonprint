<?php
session_start();
// تحقق من صلاحيات الأدمن
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}
include "init.php";
// ✅ حذف التعليق
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $comment_id = intval($_GET['id']);

    $stmt = $conn->prepare("DELETE FROM comments WHERE comment_proid = ?");
    $stmt->execute([$comment_id]);

    echo '<div class="alert alert-success text-center">✅ Comment deleted successfully</div>';

    // إعادة التوجيه بعد ثانيتين
    header("refresh:2;url=commentadmin.php");
    exit;
}

// ✅ جلب كل التعليقات مع اسم المنتج
$stmt = $conn->prepare("
    SELECT comments.*, prouducts.pro_name 
    FROM comments 
    INNER JOIN prouducts ON comments.comment_proid = prouducts.pro_id
");
$stmt->execute();
$comments = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Comments Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <h2 class="text-center mb-4">📝 كل التعليقات<a href="dashboard.php" class="btn btn-sm btn-outline-secondary me-2" title="رجوع للوحة التحكم">
    <i class="bi bi-arrow-right"></i>
  </a></h2>

    <?php if (count($comments) > 0): ?>
        <?php foreach ($comments as $comment): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">🛒 Product: <?= htmlspecialchars($comment['pro_name']) ?></h5>
                    <p class="card-text"><?= nl2br(htmlspecialchars($comment['user_comment'])) ?></p>
                    <small class="text-muted">
    👤 <?= htmlspecialchars($comment['user_email']) ?>
    | 🕒 <?= date("Y-m-d H:i", strtotime($comment['comment_date'])) ?>
</small>
                    <div class="mt-2">
                        <a href="commentadmin.php?action=delete&id=<?= $comment['comment_proid'] ?>" class="btn btn-danger btn-sm">🗑️ Delete</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="alert alert-info text-center">No comments found.</div>
    <?php endif; ?>
</div>

</body>
</html>