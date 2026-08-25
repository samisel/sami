<?php
require_once __DIR__ . '/../includes/guard.php';

$id   = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM faq WHERE id = :id');
$stmt->execute(['id' => $id]);
$faq = $stmt->fetch();

if (!$faq) {
    set_flash('error', 'السؤال غير موجود.');
    redirect(base_url('admin/faq/index.php'));
}

$pageTitle = 'تعديل سؤال شائع';
$errors    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify_or_die();

    $question  = trim($_POST['question'] ?? '');
    $answer    = trim($_POST['answer'] ?? '');
    $sortOrder = (int) ($_POST['sort_order'] ?? 0);
    $status    = ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';

    if ($question === '') { $errors[] = 'يرجى إدخال نص السؤال.'; }
    if ($answer === '') { $errors[] = 'يرجى إدخال نص الإجابة.'; }

    if (!$errors) {
        $upd = db()->prepare('UPDATE faq SET question = :question, answer = :answer, sort_order = :sort_order, status = :status WHERE id = :id');
        $upd->execute(['question' => $question, 'answer' => $answer, 'sort_order' => $sortOrder, 'status' => $status, 'id' => $id]);
        log_activity('faq_update', $question);
        set_flash('success', 'تم تحديث السؤال بنجاح.');
        redirect(base_url('admin/faq/index.php'));
    }
    $faq = array_merge($faq, ['question' => $question, 'answer' => $answer, 'sort_order' => $sortOrder, 'status' => $status]);
}

require __DIR__ . '/../includes/header.php';
?>
<div class="admin-panel" style="max-width:720px">
  <div class="admin-panel__head"><h2>تعديل السؤال</h2></div>

  <?php foreach ($errors as $error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?>

  <form method="post" action="<?= e(base_url('admin/faq/edit.php?id=' . $id)) ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) $id ?>">
    <div class="form-group">
      <label for="question">السؤال</label>
      <input class="form-control" type="text" id="question" name="question" required value="<?= e($faq['question']) ?>">
    </div>
    <div class="form-group">
      <label for="answer">الإجابة</label>
      <textarea class="form-control" id="answer" name="answer" required><?= e($faq['answer']) ?></textarea>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label for="sort_order">الترتيب</label>
        <input class="form-control" type="number" id="sort_order" name="sort_order" value="<?= (int) $faq['sort_order'] ?>">
      </div>
      <div class="form-group">
        <label for="status">الحالة</label>
        <select class="form-control" id="status" name="status">
          <option value="active" <?= $faq['status'] === 'active' ? 'selected' : '' ?>>نشط</option>
          <option value="inactive" <?= $faq['status'] === 'inactive' ? 'selected' : '' ?>>غير نشط</option>
        </select>
      </div>
    </div>
    <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
    <a href="<?= e(base_url('admin/faq/index.php')) ?>" class="btn btn-outline">إلغاء</a>
  </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
