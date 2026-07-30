<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
include 'includes/header.php';
?>

<main class="container page">
    <h1>Government Services</h1>
    <p>Choose a service and submit your request online.</p>
    <div style="margin:1rem 0;">
        <input id="service-search" type="search" placeholder="Search services..." style="width:100%; padding:.6rem; border:1px solid var(--border); border-radius:6px;">
    </div>
    <div class="card-grid">
        <?php
        $services = $conn->query('SELECT * FROM services');
        while ($service = $services->fetch_assoc()):
        ?>
            <article class="card service-card">
                <h3><?php echo htmlspecialchars($service['service_name']); ?></h3>
                <p><?php echo htmlspecialchars($service['description']); ?></p>
                <p><strong>Requirements:</strong> <?php echo htmlspecialchars($service['requirements']); ?></p>
            </article>
        <?php endwhile; ?>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function(){
    const input = document.getElementById('service-search');
    input && input.addEventListener('input', function(){
        const q = this.value.trim().toLowerCase();
        document.querySelectorAll('.service-card').forEach(card => {
            const text = card.innerText.toLowerCase();
            card.style.display = text.includes(q) ? '' : 'none';
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
