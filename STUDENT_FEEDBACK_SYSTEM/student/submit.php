<?php
// student/submit.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classification/classify.php';
requireLogin(ROLE_STUDENT);

$pageTitle   = 'Submit Feedback';
$success     = '';
$error       = '';
$classified  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content     = trim($_POST['content']      ?? '');
    $isAnonymous = isset($_POST['is_anonymous']) ? 1 : 0;

    if (strlen($content) < 10) {
        $error = 'Feedback must be at least 10 characters.';
    } elseif (strlen($content) > 2000) {
        $error = 'Feedback cannot exceed 2000 characters.';
    } else {
        $result = submitFeedback($_SESSION['user_id'], $content, $isAnonymous);
        if ($result['success']) {
            $classified = $result['category'];
            $success    = 'Your feedback has been submitted and classified as: <strong>' . ucfirst($classified) . '</strong>.';
            if ($classified === 'complaint') {
                $success .= ' It has been sent confidentially to the administrator.';
            }
        } else {
            $error = $result['error'] ?? 'Submission failed. Please try again.';
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="page-body">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<div style="flex:1;display:flex;flex-direction:column;">
<?php include __DIR__ . '/../includes/topbar.php'; ?>

<div style="max-width:700px;">

<?php if ($success): ?>
<div class="alert alert-success" data-auto-close>
    <i class="fas fa-check-circle" style="margin-top:.1rem;"></i>
    <div><?= $success ?></div>
</div>
<?php endif; ?>
<?php if ($error): ?>
<div class="alert alert-danger" data-auto-close>
    <i class="fas fa-circle-exclamation"></i> <?= e($error) ?>
</div>
<?php endif; ?>

<!-- Info Card -->
<div class="card" style="margin-bottom:1.25rem;">
    <div class="card-body" style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;">
        <div style="text-align:center;padding:.75rem;">
            <div style="font-size:1.75rem;color:var(--danger);"><i class="fas fa-triangle-exclamation"></i></div>
            <strong style="font-size:.875rem;">Complaint</strong>
            <p style="font-size:.78rem;color:#64748b;margin:.3rem 0 0;">Issues, problems, or negative experiences — kept confidential.</p>
        </div>
        <div style="text-align:center;padding:.75rem;border-left:1px solid var(--border);border-right:1px solid var(--border);">
            <div style="font-size:1.75rem;color:var(--warning);"><i class="fas fa-lightbulb"></i></div>
            <strong style="font-size:.875rem;">Suggestion</strong>
            <p style="font-size:.78rem;color:#64748b;margin:.3rem 0 0;">Ideas or recommendations for improvement.</p>
        </div>
        <div style="text-align:center;padding:.75rem;">
            <div style="font-size:1.75rem;color:var(--success);"><i class="fas fa-star"></i></div>
            <strong style="font-size:.875rem;">Compliment</strong>
            <p style="font-size:.78rem;color:#64748b;margin:.3rem 0 0;">Appreciation or praise — shared on the department board.</p>
        </div>
    </div>
</div>

<!-- Submit Form -->
<div class="card">
    <div class="card-header">Write Your Feedback</div>
    <div class="card-body">
        <form method="POST" action="">
            <div class="form-group">
                <label for="content">
                    Feedback Message
                    <span style="color:#94a3b8;font-weight:400;">(AI will auto-classify it)</span>
                </label>
                <textarea id="content" name="content" class="form-control"
                          placeholder="Describe your experience, share an idea, or express appreciation…"
                          data-maxlength="2000" rows="7"><?= e($_POST['content'] ?? '') ?></textarea>
            </div>

            <div class="form-group" style="display:flex;align-items:center;gap:.6rem;">
                <input type="checkbox" id="is_anonymous" name="is_anonymous"
                       style="width:16px;height:16px;cursor:pointer;"
                       <?= isset($_POST['is_anonymous']) ? 'checked' : '' ?>>
                <label for="is_anonymous" style="margin:0;cursor:pointer;font-weight:500;">
                    Submit anonymously
                    <span style="color:#94a3b8;font-size:.8rem;font-weight:400;">
                        — your name will not be shown
                    </span>
                </label>
            </div>

            <div style="display:flex;gap:.75rem;align-items:center;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Submit Feedback
                </button>
                <a href="<?= BASE_URL ?>/student/dashboard.php" class="btn btn-outline">Cancel</a>
                <span style="font-size:.78rem;color:#94a3b8;margin-left:auto;">
                    <i class="fas fa-robot"></i> Powered by Gemini AI
                </span>
            </div>
        </form>
    </div>
</div>

</div><!-- max-width -->
</main>
</div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
