<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
include 'includes/header.php';
?>

<main>
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <p class="eyebrow">Digital Government Services</p>
                <h1>Access public services online with ease.</h1>
                <p>Request official documents, upload requirements, track progress, and receive updates without waiting in queues.</p>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="register.php">Create Account</a>
                    <a class="btn btn-secondary" href="services.php">Explore Services</a>
                </div>
            </div>
            <div class="hero-card">
                <h3>Why citizens use e-Services Burundi</h3>
                <ul>
                    <li>Fast online requests</li>
                    <li>Secure document upload</li>
                    <li>Live application tracking</li>
                    <li>Modern government experience</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="section container">
        <div class="section-heading">
            <p class="eyebrow">About</p>
            <h2>Modern digital services for Burundi</h2>
        </div>
        <div class="card-grid">
            <article class="card">
                <h3>Transparent</h3>
                <p>Track each request from submission to approval in real time.</p>
            </article>
            <article class="card">
                <h3>Secure</h3>
                <p>Your personal information and uploaded documents are protected.</p>
            </article>
            <article class="card">
                <h3>Efficient</h3>
                <p>Reduce office visits, paperwork, and waiting times.</p>
            </article>
        </div>
    </section>

    <section class="section section-alt">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">Services</p>
                <h2>Popular government services</h2>
            </div>
            <div class="card-grid">
                <?php
                $services = $conn->query('SELECT * FROM services LIMIT 6');
                while ($service = $services->fetch_assoc()):
                ?>
                    <article class="card">
                        <h3><?php echo htmlspecialchars($service['service_name']); ?></h3>
                        <p><?php echo htmlspecialchars($service['description']); ?></p>
                    </article>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
