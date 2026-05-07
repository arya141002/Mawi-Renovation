<?php
require_once 'config/database.php';

// Get database connection
$conn = getDBConnection();

// Fetch company information
$company_query = "SELECT * FROM company_info LIMIT 1";
$company_result = $conn->query($company_query);
$company_info = null;

if ($company_result) {
    $company_info = $company_result->fetch_assoc();
}


// Fetch services
$services_query = "SELECT * FROM services WHERE is_active = 1 ORDER BY sort_order ASC";
$services_result = $conn->query($services_query);
$services = [];
while($row = $services_result->fetch_assoc()) {
    $services[] = $row;
}

// Fetch features
$features_query = "SELECT * FROM features WHERE is_active = 1 ORDER BY sort_order ASC";
$features_result = $conn->query($features_query);
$features = [];
while($row = $features_result->fetch_assoc()) {
    $features[] = $row;
}

// Fetch testimonials
$testimonials_query = "SELECT * FROM testimonials WHERE is_active = 1 ORDER BY sort_order ASC";
$testimonials_result = $conn->query($testimonials_query);
$testimonials = [];
while($row = $testimonials_result->fetch_assoc()) {
    $testimonials[] = $row;
}

// Fetch featured projects
$projects_query = "SELECT * FROM projects WHERE is_active = 1 AND is_featured = 1 ORDER BY sort_order ASC LIMIT 6";
$projects_result = $conn->query($projects_query);
$projects = [];
while($row = $projects_result->fetch_assoc()) {
    $projects[] = $row;
}

// Close connection
closeDBConnection($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $company_info['company_name'] ?? 'Mawi Renovation'; ?> - Professional Construction Services Malaysia</title>
    <meta name="description" content="<?php echo $company_info['tagline'] ?? 'Professional Construction Services in Malaysia'; ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="favicon.php">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap-style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="fas fa-tools text-primary me-2"></i>
                <?php echo $company_info['company_name'] ?? 'Mawi Renovation'; ?>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Laman Utama</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">Perkhidmatan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#projects">Projek</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#testimonials">Testimoni</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Hubungi</a>
                    </li>
                </ul>
                <div class="ms-lg-3">
                    <a href="https://api.whatsapp.com/send?phone=<?php echo str_replace('+', '', $company_info['whatsapp'] ?? '60123456789'); ?>&text=Hi MawiRenovation, I would like to inquire about your services" 
                       class="btn btn-whatsapp rounded-pill px-4">
                        <i class="fab fa-whatsapp me-2"></i>WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section text-white" style="margin-top: 50px;">
            <div class="hero-background-overlay"></div>
        <div class="container py-5 position-relative" style="z-index: 20;">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h1 class="display-4 fw-bold mb-4 animate-slide-in">
                        Perkhidmatan Pembinaan & Renovasi Profesional
                    </h1>
                    <p class="lead mb-4 animate-fade-in">
                        <?php echo $company_info['tagline'] ?? 'Mengubah Ruang, Membina Impian di Malaysia'; ?>
                    </p>
                    <div class="d-flex flex-wrap gap-3 mb-5 animate-fade-in">
                        <a href="https://api.whatsapp.com/send?phone=<?php echo str_replace('+', '', $company_info['whatsapp'] ?? '60123456789'); ?>&text=Hi MawiRenovation, I would like to get a free quote" 
                           class="btn btn-whatsapp btn-lg rounded-pill px-4 shadow">
                            <i class="fab fa-whatsapp me-2 fa-2x"></i>Dapatkan Tawaran Khusus
                            <br>
                        </a>
                        <a href="#services" class="btn btn-outline-light btn-lg rounded-pill px-4">
                            <i class="fas fa-hammer me-2"></i>Perkhidmatan Kami
                        </a>
                    </div>
                    
                    <!-- Stats -->
                    <div class="row g-4 animate-fade-in">
                        <div class="col-4">
                            <div class="text-center">
                                <h3 class="display-6 fw-bold text-warning">500+</h3>
                                <p class="mb-0">Projek Siap</p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="text-center">
                                <h3 class="display-6 fw-bold text-warning">10+</h3>
                                <p class="mb-0">Tahun Pengalaman</p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="text-center">
                                <h3 class="display-6 fw-bold text-warning">98%</h3>
                                <p class="mb-0">Kepuasan Pelanggan</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image-container animate-float">
                        <div class="card border-0 shadow-lg">
                            <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=600&q=80" 
                                 class="card-img-top" alt="Construction work">
                            <div class="card-body text-center">
                                <h5 class="card-title">Pasukan Pakar Sedia</h5>
                                <p class="card-text text-muted">Kontraktor profesional dengan tahun pengalaman</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-7 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-3">Our Services</h2>
                <p class="lead text-muted">Penyelesaian pembinaan dan renovasi menyeluruh untuk keperluan anda</p>
            </div>
            
            <div class="row g-4">
                <?php foreach($services as $index => $service): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm hover-lift service-card animate-fade-in" style="animation-delay: <?php echo $index * 0.1; ?>s">
                        <img src="<?php echo !empty($service['image_url']) ? htmlspecialchars($service['image_url']) : 'assets/images/services/default-service.jpg'; ?>" 
                             class="card-img-top" style="height: 200px; object-fit: cover;" alt="<?php echo htmlspecialchars($service['title']); ?>">
                        <div class="card-body text-center p-4">
                            <h5 class="card-title fw-bold"><?php echo htmlspecialchars($service['title']); ?></h5>
                            <p class="card-text text-muted"><?php echo htmlspecialchars($service['description']); ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-7">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=700&q=80" 
                             class="img-fluid rounded shadow" alt="About MawiRenovation">
                        <div class="position-absolute bottom-0 start-0 m-4">
                            <div class="bg-white p-3 rounded shadow">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-certificate text-warning fa-2x me-3"></i>
                                    <div>
                                        <h6 class="mb-0">Berlesen & Diperlindungi Insurans</h6>
                                        <small class="text-muted">Sijil Profesional</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h2 class="display-6 fw-bold mb-4">PAKAR TUKANG BINA RUMAH (RENOVATION) KUALA LUMPUR & SELANGOR KAMI di MAWI RENOVATION.MY.ID </h2>
                    <p class="lead mb-4">
                        <?php echo htmlspecialchars($company_info['about'] ?? 'MawiRenovation ialah syarikat pembinaan terkemuka di Malaysia yang mengkhusus dalam perkhidmatan renovasi dan pembinaan berkualiti tinggi.'); ?>
                    </p>
                    <p class="lead mb-4">Perkhidmatan kami meliputi kawasan Bangi, Kajang, Semenyih, Salak Tinggi, Sepang, Nilai, Puncak Alam, Puchong, Klang, Rawang, Seremban, Cheras, Ampang, Sentul, Ulu Kelang, Kepong, Setiawangsa, Setapak, Gombak, Bt Caves dan kawasan berdekatan. MAWIRENOVATION.MY.ID adalah syarikat pembinaan terkemuka di Malaysiag yang mengkhusus dalam perkhidmatan renovasi dan pembinaan berkualiti tinggi.</p>
                    <small>Renovation Kajang, Renovation Semenyih, Renovation Salak Tinggi, Renovation Sepang, Renovation Putrajaya, Renovation Cyberjaya, Renovation Cheras, Renovation Bukit Jalil</small>
                    <br />
                    <br>
                    <h4>KAMI DATANG KE TEMPAT ANDA</h4>
                    <div class="row g-3 mb-4">
                        <?php foreach(array_slice($features, 0, 6) as $feature): ?>
                        <div class="col-6">
                            <div class="d-flex align-items-center">
                                <i class="fas <?php echo $feature['icon']; ?> text-primary me-3"></i>
                                <span><?php echo htmlspecialchars($feature['title']); ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <a href="tel:<?php echo preg_replace('/[^0-9]/', '', $company_info['phone'] ?? '+60123456789'); ?>" class="btn btn-primary rounded-pill px-4">
                        <i class="fas fa-phone me-2"></i>Klik Untuk Telefon Langsung
                    </a>
                    <a href="https://api.whatsapp.com/send?phone=<?php echo str_replace('+', '', $company_info['whatsapp'] ?? '60123456789'); ?>&text=Hi MawiRenovation, I would like to get a free quote" class="btn btn-whatsapp btn-lg rounded-pill px-4">
                        <i class="fab fa-whatsapp me-2 fa-1x"></i>Klik Untuk WhatsApp
                    </a>
                </div>
            <div class="col-lg-6">
                <h3 class="fw-bold mb-4">Mengapa Pilih Kami?</h3>
                <div class="row g-3">
                    <div class="col-12">
                        <div class="d-flex align-items-start">
                            <div class="bg-primary rounded-circle p-2 me-3 mt-1">
                                <i class="fas fa-check text-white"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">100% Genuine</h5>
                                <p class="text-muted mb-0">Produk dan perkhidmatan kami adalah asli dan berkualiti tinggi.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-start">
                            <div class="bg-primary rounded-circle p-2 me-3 mt-1">
                                <i class="fas fa-tag text-white"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Harga Berpatutan</h5>
                                <p class="text-muted mb-0">Harga kami berpatutan dengan nilai barangan. Yang penting produk berkualiti & terbaik.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-start">
                            <div class="bg-primary rounded-circle p-2 me-3 mt-1">
                                <i class="fas fa-tools text-white"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">On-site Servis</h5>
                                <p class="text-muted mb-0">Kami akan terus ke tempat anda untuk proses servis & kenal pasti kerosakkan.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-start">
                            <div class="bg-primary rounded-circle p-2 me-3 mt-1">
                                <i class="fas fa-graduation-cap text-white"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Pengalaman Luas</h5>
                                <p class="text-muted mb-0">Kami berpengalaman luas & terlatih dalam industri kerja tukang serta bertauliah.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-start">
                            <div class="bg-primary rounded-circle p-2 me-3 mt-1">
                                <i class="fas fa-star text-white"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Testimoni Positif</h5>
                                <p class="text-muted mb-0">Anda boleh lihat pelbagai testimoni yang positif telah diberi oleh pelanggan kami.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-start">
                            <div class="bg-primary rounded-circle p-2 me-3 mt-1">
                                <i class="fas fa-shopping-cart text-white"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Pilihan Barang</h5>
                                <p class="text-muted mb-0">Anda boleh memilih & membuat pilihan barangan anda sendiri. Pilihan di tangan anda.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-start">
                            <div class="bg-primary rounded-circle p-2 me-3 mt-1">
                                <i class="fas fa-calendar-check text-white"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">7 Hari Servis</h5>
                                <p class="text-muted mb-0">Anda bebas menghubungi & membuat temujanji dgn kami pada bila-bila masa yang anda mahu.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-start">
                            <div class="bg-primary rounded-circle p-2 me-3 mt-1">
                                <i class="fas fa-smile text-white"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Pekerja Peramah</h5>
                                <p class="text-muted mb-0">Semua pekerja kami sangat peramah. Anda boleh berinteraksi dengan mereka.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-start">
                            <div class="bg-primary rounded-circle p-2 me-3 mt-1">
                                <i class="fas fa-award text-white"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1">Produk Berkualiti</h5>
                                <p class="text-muted mb-0">Semua barangan kami lulus quality inspection serta di beri jaminan yang ditetapkan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="py-7 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-3">Aktiviti Kerja Kami</h2>
                <p class="lead text-muted">Lihat projek-projek terkini yang telah kami siapkan</p>
            </div>
            
            <div class="row g-4">
                <?php foreach($projects as $project): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm project-card">
                        <img src="<?php echo htmlspecialchars($project['image_url']); ?>" 
                             class="card-img-top" alt="<?php echo htmlspecialchars($project['title']); ?>" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title fw-bold"><?php echo htmlspecialchars($project['title']); ?></h5>
                            <p class="card-text text-muted"><?php echo htmlspecialchars($project['description']); ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="py-7">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-3">Apa Kata Pelanggan Kami</h2>
                <p class="lead text-muted">Jangan hanya ambil kata kami - dengar daripada pelanggan berpuas hati kami</p>
            </div>
            
            <div class="row g-4">
                <?php foreach($testimonials as $testimonial): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm testimonial-card">
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?php echo $i <= $testimonial['rating'] ? 'text-warning' : 'text-muted'; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <p class="card-text fst-italic mb-4">"<?php echo htmlspecialchars($testimonial['testimonial']); ?>"</p>
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="mb-0"><?php echo htmlspecialchars($testimonial['client_name']); ?></h6>
                                    <small class="text-muted"><?php echo htmlspecialchars($testimonial['client_position']); ?></small>
                                    <?php if(!empty($testimonial['company'])): ?>
                                    <div><small class="text-primary"><?php echo htmlspecialchars($testimonial['company']); ?></small></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Emergency Services Section -->
    <section class="py-7 bg-primary text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="display-6 fw-bold mb-4">BANTUAN SEGERA DIMASA SULIT ANDA</h2>
                    <p class="lead mb-4">Walau dimana pun anda berada, kami tetap sedia membantu</p>
                    <p class="mb-4">Kami akan check dulu masalah anda, jika anda setuju kami akan ganti dan baiki dengan segera.</p>
                    <p class="mb-4">Kami sedia melakukan kerja-kerja EXPRESS seperti:</p>
                    <ul class="mb-4">
                        <li>Sinki tersumbat</li>
                        <li>Paip bocor</li>
                        <li>Mengecat rumah</li>
                        <li>Renovation dapur</li>
                        <li>Bilik air</li>
                        <li>Ruang tamu</li>
                        <li>Pemasangan barang elektrik dan sebagainya</li>
                    </ul>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="tel:<?php echo preg_replace('/[^0-9]/', '', $company_info['phone'] ?? '+60123456789'); ?>" 
                           class="btn btn-light rounded-pill px-4">
                            <i class="fas fa-phone me-2"></i>KLIK UNTUK CALL
                        </a>
                        <a href="https://api.whatsapp.com/send?phone=<?php echo str_replace('+', '', $company_info['whatsapp'] ?? '60123456789'); ?>&text=Hi MawiRenovation, I need emergency service" 
                           class="btn btn-success rounded-pill px-4">
                            <i class="fab fa-whatsapp me-2"></i>KLIK UNTUK WHATSAPP
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="text-center">
                        <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=600&q=80" 
                             class="img-fluid rounded shadow" alt="Emergency Services">
                        <div class="mt-4">
                            <div class="bg-white text-dark p-4 rounded shadow">
                                <div class="d-flex align-items-center justify-content-center mb-3">
                                    <i class="fas fa-shield-alt text-success fa-2x me-3"></i>
                                    <h4 class="mb-0">Genuine & Bergaransi</h4>
                                </div>
                                <p class="mb-0 text-center">Semua bahan dan perkhidmatan kami adalah 100% genuine dengan jaminan kualiti</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-7 bg-gradient-dark text-white">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <h2 class="display-6 fw-bold mb-4">Hubungi Kami</h2>
                    <p class="lead mb-4">Sedia untuk memulakan projek anda? Hubungi kami hari ini untuk perundingan dan sebut harga percuma.</p>
                    
    
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-success rounded-circle p-3 me-4">
                            <i class="fab fa-whatsapp fa-lg"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">WhatsApp</h5>
                            <p class="mb-0"><?php echo $company_info['whatsapp'] ?? '+60123456789'; ?></p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-info rounded-circle p-3 me-4">
                            <i class="fas fa-envelope fa-lg"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">Emel</h5>
                            <p class="mb-0"><?php echo $company_info['email'] ?? 'info@mawirenovation.com'; ?></p>
                        </div>
                    </div>
                </div>
                
                
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white pt-5 pb-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5 class="fw-bold mb-4">
                        <i class="fas fa-tools me-2 text-primary"></i>
                        <?php echo $company_info['company_name'] ?? 'MawiRenovation'; ?>
                    </h5>
                    <p class="text-muted"><?php echo $company_info['tagline'] ?? 'Professional Construction Services in Malaysia'; ?></p>
                    <div class="d-flex gap-3">
                        <?php if(!empty($company_info['facebook'])): ?>
                        <a href="<?php echo $company_info['facebook']; ?>" class="text-white"><i class="fab fa-facebook-f fa-lg"></i></a>
                        <?php endif; ?>
                        <?php if(!empty($company_info['instagram'])): ?>
                        <a href="<?php echo $company_info['instagram']; ?>" class="text-white"><i class="fab fa-instagram fa-lg"></i></a>
                        <?php endif; ?>
                        <a href="https://api.whatsapp.com/send?phone=<?php echo str_replace('+', '', $company_info['whatsapp'] ?? '60123456789'); ?>" class="text-white">
                            <i class="fab fa-whatsapp fa-lg"></i>
                        </a>
                    </div>
                </div>
                
                <div class="col-md-2">
                    <h6 class="fw-bold mb-4">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#home" class="text-muted text-decoration-none">Home</a></li>
                        <li class="mb-2"><a href="#services" class="text-muted text-decoration-none">Services</a></li>
                        <li class="mb-2"><a href="#about" class="text-muted text-decoration-none">About</a></li>
                        <li class="mb-2"><a href="#projects" class="text-muted text-decoration-none">Projects</a></li>
                        <li class="mb-2"><a href="#contact" class="text-muted text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                
                <div class="col-md-3">
                    <h6 class="fw-bold mb-4">Services</h6>
                    <ul class="list-unstyled">
                        <?php foreach(array_slice($services, 0, 5) as $service): ?>
                        <li class="mb-2 text-muted"><?php echo htmlspecialchars($service['title']); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div class="col-md-3">
                    <h6 class="fw-bold mb-4">Contact Info</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2 text-muted"><i class="fas fa-phone me-2"></i> <?php echo $company_info['phone'] ?? '+60123456789'; ?></li>
                        <li class="mb-2 text-muted"><i class="fas fa-envelope me-2"></i> <?php echo $company_info['email'] ?? 'info@mawirenovation.com'; ?></li>
                    </ul>
                </div>
            </div>
            
            <hr class="my-4 border-secondary">
            <div class="text-center text-muted">
                <p class="mb-0">&copy; 2026 <?php echo $company_info['company_name'] ?? 'MawiRenovation'; ?>. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Floating Button -->
    <a href="https://api.whatsapp.com/send?phone=<?php echo str_replace('+', '', $company_info['whatsapp'] ?? '60123456789'); ?>&text=Hi MawiRenovation, I would like to inquire about your services" 
       class="whatsapp-float-btn btn btn-success shadow-lg" target="_blank">
        <i class="fab fa-whatsapp fa-4x"></i>
    </a>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="assets/js/bootstrap-main.js"></script>
</body>
</html>