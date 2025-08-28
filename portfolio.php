<?php
require_once 'includes/header.php';
require_once 'config/database.php';

// Fetch all portfolio items
$portfolioQuery = $pdo->query("SELECT * FROM portfolio ORDER BY id DESC");
$portfolioItems = $portfolioQuery->fetchAll(PDO::FETCH_ASSOC);

// Get unique categories
$categories = [];
foreach ($portfolioItems as $item) {
    if (!empty($item['category']) && !in_array($item['category'], $categories)) {
        $categories[] = $item['category'];
    }
}
?>

<!-- Portfolio Header -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center mb-5">
                <h1 class="section-title">Our Portfolio</h1>
                <p class="lead">Explore our successful projects and see how we've helped businesses like yours</p>
            </div>
        </div>
        
        <!-- Category Filters -->
        <?php if (!empty($categories)): ?>
        <div class="row mb-5">
            <div class="col-md-12 text-center">
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-primary active" data-filter="all">All</button>
                    <?php foreach ($categories as $category): ?>
                    <button type="button" class="btn btn-outline-primary" data-filter="<?php echo strtolower($category); ?>"><?php echo $category; ?></button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Portfolio Grid -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <?php if (empty($portfolioItems)): ?>
            <div class="col-md-12 text-center">
                <p>No portfolio items to display yet. Please check back later.</p>
            </div>
            <?php else: ?>
                <?php foreach($portfolioItems as $item): ?>
                <div class="col-md-4 mb-4 portfolio-item" data-category="<?php echo strtolower($item['category']); ?>">
                    <div class="card h-100 shadow">
                        <img src="assets/uploads/portfolio/<?php echo $item['image']; ?>" class="card-img-top" alt="<?php echo $item['project_name']; ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $item['project_name']; ?></h5>
                            <p class="card-text"><?php echo substr($item['description'], 0, 100) . '...'; ?></p>
                            <?php if (!empty($item['category'])): ?>
                            <span class="badge bg-primary"><?php echo $item['category']; ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="card-footer bg-transparent">
                            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#portfolioModal<?php echo $item['id']; ?>">
                                View Details
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Portfolio Modal -->
                <div class="modal fade" id="portfolioModal<?php echo $item['id']; ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title"><?php echo $item['project_name']; ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <img src="assets/uploads/portfolio/<?php echo $item['image']; ?>" class="img-fluid mb-3" alt="<?php echo $item['project_name']; ?>">
                                <p><?php echo $item['description']; ?></p>
                                <?php if (!empty($item['category'])): ?>
                                <p><strong>Category:</strong> <span class="badge bg-primary"><?php echo $item['category']; ?></span></p>
                                <?php endif; ?>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-8 mx-auto text-center">
                <h2>Ready to start your project?</h2>
                <p class="lead">Let's discuss how we can help bring your vision to life.</p>
                <a href="contact.php" class="btn btn-primary btn-lg">Get In Touch</a>
            </div>
        </div>
    </div>
</section>

<script>
// Portfolio filtering
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('[data-filter]');
    const portfolioItems = document.querySelectorAll('.portfolio-item');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            
            // Update active button
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Filter items
            portfolioItems.forEach(item => {
                if (filter === 'all' || item.getAttribute('data-category') === filter) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>