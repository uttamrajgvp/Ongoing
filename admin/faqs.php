<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/FAQ.php';

$pageTitle = 'FAQs - Admin Panel';
$faqClass = new FAQ();

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $result = $faqClass->deleteFAQ($id);
    
    if ($result['success']) {
        setFlash('success', $result['message']);
    } else {
        setFlash('danger', $result['message']);
    }
    
    redirect(SITE_URL . '/admin/faqs.php');
}

// Handle create/update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid security token');
    } else {
        $question = sanitize($_POST['question'] ?? '');
        $answer = $_POST['answer'] ?? '';
        $category = sanitize($_POST['category'] ?? 'general');
        $order = intval($_POST['display_order'] ?? 0);
        
        if (empty($question) || empty($answer)) {
            setFlash('danger', 'Question and answer are required');
        } else {
            if (isset($_POST['id']) && $_POST['id'] > 0) {
                $result = $faqClass->updateFAQ(intval($_POST['id']), $question, $answer, $category, $order);
            } else {
                $result = $faqClass->createFAQ($question, $answer, $category, $order);
            }
            
            if ($result['success']) {
                setFlash('success', $result['message']);
                redirect(SITE_URL . '/admin/faqs.php');
            } else {
                setFlash('danger', $result['message']);
            }
        }
    }
}

// Get FAQ for editing
$editFAQ = null;
if (isset($_GET['edit'])) {
    $editFAQ = $faqClass->getFAQById(intval($_GET['edit']));
}

// Get all FAQs
$faqs = $faqClass->getAllFAQs(false);

include __DIR__ . '/includes/admin_header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1><i class="fas fa-question-circle"></i> FAQs</h1>
</div>

<div class="grid grid-cols-3" style="gap: 2rem;">
    <!-- FAQ Form -->
    <div style="grid-column: span 1;">
        <div class="card">
            <div class="card-header">
                <h3 style="margin: 0;">
                    <i class="fas fa-<?php echo $editFAQ ? 'edit' : 'plus'; ?>"></i>
                    <?php echo $editFAQ ? 'Edit FAQ' : 'Add FAQ'; ?>
                </h3>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <?php if ($editFAQ): ?>
                    <input type="hidden" name="id" value="<?php echo $editFAQ['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="question" class="form-label required">Question</label>
                        <input 
                            type="text" 
                            id="question" 
                            name="question" 
                            class="form-control" 
                            required
                            value="<?php echo htmlspecialchars($editFAQ['question'] ?? ''); ?>"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="answer" class="form-label required">Answer</label>
                        <textarea 
                            id="answer" 
                            name="answer" 
                            class="form-control" 
                            rows="6"
                            required
                        ><?php echo htmlspecialchars($editFAQ['answer'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="category" class="form-label">Category</label>
                        <select id="category" name="category" class="form-control form-select">
                            <option value="general" <?php echo ($editFAQ['category'] ?? 'general') === 'general' ? 'selected' : ''; ?>>General</option>
                            <option value="account" <?php echo ($editFAQ['category'] ?? '') === 'account' ? 'selected' : ''; ?>>Account</option>
                            <option value="payment" <?php echo ($editFAQ['category'] ?? '') === 'payment' ? 'selected' : ''; ?>>Payment</option>
                            <option value="download" <?php echo ($editFAQ['category'] ?? '') === 'download' ? 'selected' : ''; ?>>Download</option>
                            <option value="technical" <?php echo ($editFAQ['category'] ?? '') === 'technical' ? 'selected' : ''; ?>>Technical</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="display_order" class="form-label">Display Order</label>
                        <input 
                            type="number" 
                            id="display_order" 
                            name="display_order" 
                            class="form-control" 
                            value="<?php echo $editFAQ['display_order'] ?? 0; ?>"
                        >
                    </div>
                    
                    <div style="display: flex; gap: 0.5rem;">
                        <button type="submit" class="btn btn-primary" style="flex: 1;">
                            <i class="fas fa-save"></i> <?php echo $editFAQ ? 'Update' : 'Create'; ?>
                        </button>
                        <?php if ($editFAQ): ?>
                        <a href="<?php echo SITE_URL; ?>/admin/faqs.php" class="btn btn-outline">
                            <i class="fas fa-times"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- FAQs List -->
    <div style="grid-column: span 2;">
        <div class="card">
            <div class="card-body" style="padding: 0;">
                <?php if (empty($faqs)): ?>
                    <div class="empty-state">
                        <i class="fas fa-question-circle"></i>
                        <h3>No FAQs yet</h3>
                        <p>Add frequently asked questions for your customers</p>
                    </div>
                <?php else: ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Question</th>
                                <th>Category</th>
                                <th>Order</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($faqs as $faq): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($faq['question']); ?></strong>
                                    <br>
                                    <small style="color: var(--text-secondary);">
                                        <?php echo substr(htmlspecialchars($faq['answer']), 0, 100); ?>...
                                    </small>
                                </td>
                                <td>
                                    <span class="status-badge badge-secondary">
                                        <?php echo ucfirst($faq['category']); ?>
                                    </span>
                                </td>
                                <td><?php echo $faq['display_order']; ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="<?php echo SITE_URL; ?>/admin/faqs.php?edit=<?php echo $faq['id']; ?>" class="btn btn-sm btn-primary btn-icon">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button 
                                            onclick="confirmDelete('Delete this FAQ?', '<?php echo SITE_URL; ?>/admin/faqs.php?delete=<?php echo $faq['id']; ?>')" 
                                            class="btn btn-sm btn-danger btn-icon"
                                        >
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(message, url) {
    if (confirm(message)) {
        window.location.href = url;
    }
}
</script>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>

