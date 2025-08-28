<?php
require_once 'includes/header.php';
require_once 'config/database.php';

// Fetch all services
$servicesQuery = $pdo->query("SELECT * FROM services ORDER BY id");
$services = $servicesQuery->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Services Header -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center mb-5">
                <h1 class="section-title">Our Services</h1>
                <p class="lead">Comprehensive technology solutions tailored to your business needs</p>
            </div>
        </div>
    </div>
</section>

<!-- Services List -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <?php foreach($services as $service): ?>
            <div class="col-md-6 mb-5">
                <div class="card service-card h-100 shadow">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-laptop-code fa-2x text-primary me-3"></i>
                            <h3 class="card-title mb-0"><?php echo $service['title']; ?></h3>
                        </div>
                        <p class="card-text"><?php echo $service['description']; ?></p>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">Customized solutions for your specific needs</li>
                            <li class="list-group-item">Expert consultation and support</li>
                            <li class="list-group-item">Ongoing maintenance and updates</li>
                        </ul>
                    </div>
                    <div class="card-footer bg-transparent">
                        <a href="contact.php" class="btn btn-primary">Get This Service</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Process Section -->
<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-md-12 text-center">
                <h2 class="section-title">Our Process</h2>
                <p>How we work with you to deliver exceptional results</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3 text-center mb-4">
                <div class="process-step">
                    <div class="step-number bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <span class="h4 mb-0">1</span>
                    </div>
                    <h4>Discovery</h4>
                    <p>We learn about your business, goals, and challenges</p>
                </div>
            </div>
            <div class="col-md-3 text-center mb-4">
                <div class="process-step">
                    <div class="step-number bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <span class="h4 mb-0">2</span>
                    </div>
                    <h4>Planning</h4>
                    <p>We create a customized solution plan</p>
                </div>
            </div>
            <div class="col-md-3 text-center mb-4">
                <div class="process-step">
                    <div class="step-number bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <span class="h4 mb-0">3</span>
                    </div>
                    <h4>Development</h4>
                    <p>We build your solution with precision</p>
                </div>
            </div>
            <div class="col-md-3 text-center mb-4">
                <div class="process-step">
                    <div class="step-number bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <span class="h4 mb-0">4</span>
                    </div>
                    <h4>Delivery</h4>
                    <p>We implement and support your solution</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <h3>Ready to discuss your project?</h3>
                <p class="lead">Contact us today for a free consultation.</p>
            </div>
            <div class="col-md-4 text-end">
                <a href="contact.php" class="btn btn-light btn-lg">Get Started</a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>