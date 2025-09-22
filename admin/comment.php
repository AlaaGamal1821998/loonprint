<?php
$title = "Details";
$nonavbar = "";
include "init.php";

// احصل على معرف المنتج بأمان
$proid = isset($_GET['proid']) ? intval($_GET['proid']) : 0;

// معالجة الفورم قبل أي طباعة HTML
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $commentproid = isset($_POST['comment_proid']) ? intval($_POST['comment_proid']) : 0;
    $useremail = isset($_POST['user_email']) ? trim($_POST['user_email']) : '';
    $usercomment = isset($_POST['user_comment']) ? trim($_POST['user_comment']) : '';
    $addcomment = isset($_POST['addcommentt']);

    if ($addcomment) {
        if (empty($useremail) || empty($usercomment)) {
            $error_message = "You need to write your email and comment.";
        } else {
            // التاريخ والوقت الحالي للكومنت
            $commentdate = date('Y-m-d');
            

            // إدراج الكومنت في قاعدة البيانات
            $stmt = $conn->prepare("INSERT INTO comments(user_email, user_comment, comment_proid, comment_date)
                                    VALUES(:uemail, :ucomment, :ucommentproid, :ucdate)");
            $stmt->execute([
                'uemail' => $useremail,
                'ucomment' => $usercomment,
                'ucommentproid' => $commentproid,
                'ucdate' => $commentdate
            ]);

           
            header("Location: prodetails.php?proid=" . $commentproid);
            exit;
        }
    }
}
?>

<!-- ✅ HTML يبدأ بعد معالجة POST -->
<div class="card mb-3 container">
    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) . '?proid=' . $proid; ?>">
        <h5 class="text-center">هل تريد التعليق على هذا المنتج؟</h5>

        <!-- Hidden Product ID -->
        <input type="hidden" name="comment_proid" value="<?php echo $proid; ?>">

        <!-- Email Field -->
        <div class="mb-3">
            <label class="form-label">البريد الالكتروني</label>
            <input type="email" class="form-control" name="user_email" placeholder="Your Email" required>
        </div>

        <!-- Comment Field -->
        <div class="mb-3">
            <label class="form-label">تعليقك</label>
            <textarea class="form-control" rows="3" name="user_comment" placeholder="Write your comment..." required></textarea>
        </div>

        <!-- Submit Button -->
        <div class="d-grid gap-6 col-6">
            <input class="btn btn-primary m-2" value="اضافة التعليق" type="submit" name="addcommentt">
        </div>

        <!-- Error Message -->
        <?php if (!empty($error_message)) : ?>
            <div class="alert alert-danger text-center" role="alert">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>
    </form>
</div>