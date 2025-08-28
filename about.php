<?php
require_once 'includes/header.php';
require_once 'config/database.php';

// Fetch team members
$teamQuery = $pdo->query("SELECT * FROM team ORDER BY id");
$teamMembers = $teamQuery->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- About Header -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center mb-5">
                <h1 class="section-title">About CoreTech Innovations</h1>
                <p class="lead">We are a team of passionate technologists dedicated to transforming your vision into reality</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <h2>Our Mission</h2>
                <p>To empower businesses with innovative technology solutions that drive growth, efficiency, and competitive advantage in the digital age.</p>
                <p>We believe that technology should be an enabler, not a barrier. That's why we focus on creating intuitive, powerful solutions that solve real business problems.</p>
            </div>
            <div class="col-md-6">
                <h2>Our Vision</h2>
                <p>To be the leading technology partner for businesses seeking to innovate, transform, and excel in their respective industries.</p>
                <p>We envision a future where technology seamlessly integrates with business strategy to create extraordinary outcomes for our clients and their customers.</p>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row mb-5">
            <div class="col-md-12 text-center">
                <h2 class="section-title">Our Team</h2>
                <p>Meet the talented individuals behind CoreTech Innovations</p>
            </div>
        </div>
        <div class="row">
            <?php foreach($teamMembers as $member): ?>
            <div class="col-md-4">
                <div class="team-member">
                    <img src="assets/uploads/team/<?php echo $member['image']; ?>" alt="<?php echo $member['name']; ?>" class="img-fluid">
                    <h4><?php echo $member['name']; ?></h4>
                    <p class="text-primary"><?php echo $member['role']; ?></p>
                    <p><?php echo $member['bio']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-md-12 text-center">
                <h2 class="section-title">Our Values</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 text-center mb-4">
                <i class="fas fa-lightbulb fa-3x text-primary mb-3"></i>
                <h4>Innovation</h4>
                <p>We constantly explore new ideas and technologies to deliver cutting-edge solutions.</p>
            </div>
            <div class="col-md-4 text-center mb-4">
                <i class="fas fa-handshake fa-3x text-primary mb-3"></i>
                <h4>Collaboration</h4>
                <p>We work closely with our clients to ensure their vision is realized in every project.</p>
            </div>
            <div class="col-md-4 text-center mb-4">
                <i class="fas fa-medal fa-3x text-primary mb-3"></i>
                <h4>Excellence</h4>
                <p>We are committed to delivering the highest quality in everything we do.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>