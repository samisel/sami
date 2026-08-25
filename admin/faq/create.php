<?php
require_once __DIR__ . '/../includes/guard.php';

$pageTitle = 'إضافة سؤال شائع';
$errors    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_die();

    $question  = trim($_POST['question'] ?? '');
    $answer    = trim($_POST['answer'] ?? '');
    $sortOrder = (int) ($_POST['sort_order'] ?? 0);
    $status    = ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';

    if ($question === '') {
        $errors[] = 'يرجى إدخال نص السؤال.';
    }
    if ($answer === '') {
        $errors[] = 'يرجى إدخال نص الإجابة.';
    }

    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO faq (question, answer, sort_order, status) VALUES (:question, :answer, :sort_order, :status)');
        $stmt->execute(['question' => $question, 'answer' => $answer, 'sort_order' => $sortOrder, 'status' => $status]);
        log_activity('faq_create', $question);
        set_flash('success', 'تمت إضافة السؤال بنجاح.');
        redirect(base_url('admin/faq/index.php'));
    }
}

require __DIR__ . '/../includes/header.php';
?>
<div class="admin-panel" style="max-width:720px">
  <div class="admin-panel__head"><h2>إضافة سؤال جديد</h2></div>

  <?php foreach ($errors as $error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?>

  <form method="post" action="<?= e(base_url('admin/faq/create.php')) ?>">
    <?= csrf_field() ?>
    <div class="form-group">
      <label for="question">السؤال</label>
      <input class="form-control" type="text" id="question" name="question" required value="<?= e($_POST['question'] ?? '') ?>">
    </div>
    <div class="form-group">
      <label for="answer">الإجابة</label>
      <textarea class="form-control" id="answer" name="answer" required><?= e($_POST['answer'] ?? '') ?></textarea>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label for="sort_order">الترتيب</label>
        <input class="form-control" type="number" id="sort_order" name="sort_order" value="<?= e($_POST['sort_order'] ?? '0') ?>">
      </div>
      <div class="form-group">
        <label for="status">الحالة</label>
        <select class="form-control" id="status" name="status">
          <option value="active">نشط</option>
          <option value="inactive">غير نشط</option>
        </select>
      </div>
    </div>
    <button type="submit" class="btn btn-primary">حفظ السؤال</button>
    <a href="<?= e(base_url('admin/faq/index.php')) ?>" class="btn btn-outline">إلغاء</a>
  </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
