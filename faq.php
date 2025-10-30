<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/Support.php';

$pageTitle = 'FAQ - ' . getSetting('site_name', 'DigitalPro');

$supportClass = new Support();
$faqs = $supportClass->getAllFAQs();

// Group FAQs by category
$groupedFaqs = [];
foreach ($faqs as $faq) {
    $category = $faq['category'] ?: 'General';
    $groupedFaqs[$category][] = $faq;
}

include __DIR__ . '/includes/header.php';
?>

<div class="container mt-4 mb-4">
    <div class="text-center mb-4">
        <h1><i class="fas fa-question-circle"></i> Frequently Asked Questions</h1>
        <p style="color: var(--text-secondary); font-size: 1.125rem;">Find answers to common questions</p>
    </div>
    
    <?php if (empty($faqs)): ?>
        <div class="card">
            <div class="card-body text-center" style="padding: 3rem;">
                <i class="fas fa-question-circle" style="font-size: 4rem; color: var(--text-tertiary); opacity: 0.5; margin-bottom: 1rem;"></i>
                <h3>No FAQs available</h3>
                <p style="color: var(--text-secondary);">Check back later for frequently asked questions.</p>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($groupedFaqs as $category => $categoryFaqs): ?>
        <div class="mb-4">
            <h2 class="mb-3" style="color: var(--primary-color);">
                <i class="fas fa-folder"></i> <?php echo htmlspecialchars($category); ?>
            </h2>
            
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <?php foreach ($categoryFaqs as $index => $faq): ?>
                <div class="card">
                    <div class="card-body">
                        <div 
                            style="display: flex; justify-content: space-between; align-items: start; cursor: pointer; user-select: none;"
                            onclick="document.getElementById('faq-<?php echo $faq['id']; ?>').classList.toggle('active'); this.querySelector('.toggle-icon').classList.toggle('rotate');"
                        >
                            <h4 style="margin: 0; flex: 1;">
                                <i class="fas fa-question-circle" style="color: var(--primary-color);"></i>
                                <?php echo htmlspecialchars($faq['question']); ?>
                            </h4>
                            <i class="fas fa-chevron-down toggle-icon" style="color: var(--text-secondary); transition: transform 0.3s ease;"></i>
                        </div>
                        
                        <div id="faq-<?php echo $faq['id']; ?>" class="faq-answer" style="display: none; margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--border-color); color: var(--text-secondary);">
                            <?php echo nl2br(htmlspecialchars($faq['answer'])); ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- Still have questions -->
    <div class="card mt-4" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));">
        <div class="card-body text-center" style="padding: 2rem; color: white;">
            <h3 style="color: white; margin-bottom: 1rem;">Still have questions?</h3>
            <p style="opacity: 0.9; margin-bottom: 1.5rem;">Can't find the answer you're looking for? Contact our support team.</p>
            <a href="<?php echo SITE_URL; ?>/contact.php" class="btn btn-lg" style="background-color: white; color: var(--primary-color);">
                <i class="fas fa-envelope"></i> Contact Support
            </a>
        </div>
    </div>
</div>

<style>
.faq-answer.active {
    display: block !important;
}

.toggle-icon.rotate {
    transform: rotate(180deg);
}
</style>

<script>
// Auto-expand FAQ from URL hash
document.addEventListener('DOMContentLoaded', () => {
    if (window.location.hash) {
        const faqId = window.location.hash.substring(1);
        const element = document.getElementById(faqId);
        if (element) {
            element.classList.add('active');
            element.scrollIntoView({ behavior: 'smooth' });
        }
    }
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>

