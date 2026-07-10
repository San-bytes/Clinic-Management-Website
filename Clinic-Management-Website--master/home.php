<?php
include_once 'doctors_front.php';
?>
<?php
include 'db.php';
?>
<body class="home-page">
<section class="specialities-section" id="specialities">
    <h2 class="section-title">Our Specialities</h2>
    <p class="section-subtitle">Personalized Ayurvedic treatments for various health conditions</p>
    
    <div class="specialities-grid">
        <a href="speciality_details.php?speciality=Asthma" class="speciality-card">
            <h3>Asthma</h3>
            <p>Holistic Ayurvedic remedies for better breathing.</p>
        </a>
        <a href="speciality_details.php?speciality=Piles" class="speciality-card">
            <h3>Piles</h3>
            <p>Effective herbal treatments for relief.</p>
        </a>
        <a href="speciality_details.php?speciality=Liver%20and%20Kidney%20Diseases" class="speciality-card">
            <h3>Liver and Kidney Diseases</h3>
            <p>Detox and rejuvenate your vital organs.</p>
        </a>
        <a href="speciality_details.php?speciality=Thyroid%20Problems" class="speciality-card">
            <h3>Thyroid Problems</h3>
            <p>Balance hormones naturally.</p>
        </a>
        <a href="speciality_details.php?speciality=Joint%20and%20Back%20Pain" class="speciality-card">
            <h3>Joint and Back Pain</h3>
            <p>Ayurvedic therapies for pain relief.</p>
        </a>
        <a href="speciality_details.php?speciality=Skin%20Diseases" class="speciality-card">
            <h3>Skin Diseases</h3>
            <p>Natural skincare for healthy skin.</p>
        </a>
        <a href="speciality_details.php?speciality=PCOD%20and%20PCOS" class="speciality-card">
            <h3>PCOD and PCOS</h3>
            <p>Hormonal balance through Ayurveda.</p>
        </a>
        <a href="speciality_details.php?speciality=Stroke%20Treatment" class="speciality-card">
            <h3>Stroke Treatment</h3>
            <p>Rehabilitation with Ayurvedic therapies.</p>
        </a>
        <a href="speciality_details.php?speciality=Kidney%20Stone" class="speciality-card">
            <h3>Kidney Stone</h3>
            <p>Natural solutions for stone removal.</p>
        </a>
        <a href="speciality_details.php?speciality=Varicose%20Veins" class="speciality-card">
            <h3>Varicose Veins</h3>
            <p>Ayurvedic treatments for vein health.</p>
        </a>
    </div>
</section>
<section class="video-section">
    <iframe src="video.php" width="100%" height="700px" style="border:0;" allowfullscreen></iframe>
</section>

<section class="gallery-section">
    <h2 class="gallery-title">Our Ayurvedic Journey</h2>
    <div class="gallery-container">
        <div class="gallery-item">
            <img src="images/ayur3.jpg" alt="Ayurvedic Treatment">
        </div>
        <div class="gallery-item">
            <img src="images/Ayur2.jpg" alt="Herbal Medicine Preparation">
        </div>
        <div class="gallery-item">
            <img src="images/ayur4.jpg" alt="Traditional Healing">
        </div>
        <div class="gallery-item">
            <img src="images/ayur5.jpg" alt="Ayurvedic Spa">
        </div>
        <div class="gallery-item">
            <img src="images/Ayur1.jpg" alt="Herbal Medicine Preparation">
        </div>
    </div>
</section>
<section>
<iframe 
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3889.5822976181003!2d77.65422747358714!3d12.870233617095577!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bae6caf4f7a6081%3A0xd0857b8a0891fa2c!2sPATIL%20&#39;S%20DHANAVANTRI%20AYURVEDALAYA!5e0!3m2!1sen!2sin!4v1742218339999!5m2!1sen!2sin" 
    width="100%" 
    height="350px" 
    style="border:0;" 
    allowfullscreen="" 
    loading="lazy">
</iframe>
</section>
<?php
include_once 'footer.php';
?>
