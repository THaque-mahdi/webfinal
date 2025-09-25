<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roaming Routes - Bangladesh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="img/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="theme.css">
</head>

<body>
    <!-- Bootstrap Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
        <div class="nav">
            <a class="navbar-brand fw-bold fs-3 me-auto" href="index.php">Roaming Routes</a>
            <button class="navbar-toggler nav-btn ms-3" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#cities">Cities</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#places">Places</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#sales">Sales</a>
                    </li>
                    <li class="nav-item">
                        <?php
                        if (isset($_SESSION['user_id'])): ?>
                            <a class="nav-link nav-login" href="dashboard.php">Dashboard</a>
                        <?php else: ?>
                            <a class="nav-link nav-login" href="login.html">Login</a>
                        <?php endif; ?>
                    </li>
                    <li class="nav-item">
                        <div class="theme-container">
                            <button class="theme-toggle" id="themeToggle" title="Toggle Theme">
                                <i class="fas fa-moon" id="themeIcon"></i>
                            </button>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="home" id="home">
        <div class="hero-image">
            <img src="img/navbarlogo.jpg" alt="Beautiful landscape of Bangladesh">
            <div class="welcome-text">
                <h5>DISCOVER YOUR NEXT</h5>
                <h2>ADVENTURE</h2>
                <p>Roaming Routes provides unforgettable travel experiences across Bangladesh. <br> Contact us and enjoy
                    your trip with our expert guides.</p>
            </div>
        </div>

        <form action="#" method="post" class="booking-form">
            <div class="form-group">
                <label for="destination">Destination</label>
                <select id="destination" class="form-control" required>
                    <option value="">Select a destination</option>
                    <option value="dhaka">Dhaka</option>
                    <option value="sylhet">Sylhet</option>
                    <option value="chittagong">Chittagong</option>
                    <option value="cox-bazar">Cox's Bazar</option>
                    <option value="sundarbans">Sundarbans</option>
                </select>
            </div>
            <div class="form-group">
                <label for="check-in">Check In</label>
                <input type="date" id="check-in" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="check-out">Check Out</label>
                <input type="date" id="check-out" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="guests">Guests</label>
                <input type="number" id="guests" class="form-control" min="1" placeholder="Number of guests" required>
            </div>
            <div class="form-group">
                <label for="Vehical">Vehical</label>
                <select id="Vehical" class="form-control" required>
                    <option value="">Select Vehical</option>
                    <option value="flight">Flight</option>
                    <option value="train">Train</option>
                    <option value="bus">Bus</option>
                </select>
            </div>
            <button type="submit" class="search-btn">Search Packages</button>
        </form>

        <div class="features container">
            <article class="feature-card">
                <span class="feature-icon">
                    <i class="fa-solid fa-map-location-dot"></i>
                </span>
                <h3>Tailored Journeys</h3>
                <p>Personalized travel planning with our seasoned experts ensures every trip is perfect for you.</p>
            </article>
            <article class="feature-card">
                <span class="feature-icon">
                    <i class="fa-solid fa-tags"></i>
                </span>
                <h3>Exclusive Deals</h3>
                <p>Discover hidden gems and unique experiences with our special member-only deals.</p>
            </article>
            <article class="feature-card">
                <span class="feature-icon">
                    <i class="fa-solid fa-headset"></i>
                </span>
                <h3>24/7 Support</h3>
                <p>Enjoy peace of mind with our dedicated support team available around the clock.</p>
            </article>
            <article class="feature-card">
                <span class="feature-icon">
                    <i class="fa-solid fa-compass"></i>
                </span>
                <h3>Local Guides</h3>
                <p>Experience authentic culture with our knowledgeable local guides.</p>
            </article>
        </div>
    </section>

    <section class="cities container" id="cities">
        <div class="section-header">
            <h1>Explore Our Cities</h1>
            <p>Discover the diverse regions of Bangladesh</p>
        </div>

        <div class="city-grid">
            <article class="city-card">
                <div class="city-image">
                    <img src="img/dhaka.jpg" alt="Dhaka city">
                    <div class="city-overlay">
                        <h3>Dhaka</h3>
                        <div class="city-meta">
                            <span><i class="fas fa-map-marker-alt"></i> Capital City</span>
                            <span><i class="fas fa-dollar-sign"></i> From 6,000 BDT</span>
                        </div>
                    </div>
                </div>
                <div class="city-content">
                    <p>Experience the vibrant capital with its rich history and modern attractions.</p>
                    <a href="#" class="explore-btn">Explore <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>

            <article class="city-card">
                <div class="city-image">
                    <img src="img/sylhet.jpg" alt="Sylhet city">
                    <div class="city-overlay">
                        <h3>Sylhet</h3>
                        <div class="city-meta">
                            <span><i class="fas fa-map-marker-alt"></i> Tea Capital</span>
                            <span><i class="fas fa-dollar-sign"></i> From 4,500 BDT</span>
                        </div>
                    </div>
                </div>
                <div class="city-content">
                    <p>Discover lush tea gardens and breathtaking waterfalls in this scenic region.</p>
                    <a href="#" class="explore-btn">Explore <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>

            <article class="city-card">
                <div class="city-image">
                    <img src="img/barishal.jpg" alt="Barishal city">
                    <div class="city-overlay">
                        <h3>Barishal</h3>
                        <div class="city-meta">
                            <span><i class="fas fa-map-marker-alt"></i> Riverine City</span>
                            <span><i class="fas fa-dollar-sign"></i> From 5,500 BDT</span>
                        </div>
                    </div>
                </div>
                <div class="city-content">
                    <p>Explore the Venice of the East with its numerous rivers and lush landscapes.</p>
                    <a href="#" class="explore-btn">Explore <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>

            <article class="city-card">
                <div class="city-image">
                    <img src="img/khulna.jpg" alt="Khulna city">
                    <div class="city-overlay">
                        <h3>Khulna</h3>
                        <div class="city-meta">
                            <span><i class="fas fa-map-marker-alt"></i> Gateway to Sundarbans</span>
                            <span><i class="fas fa-dollar-sign"></i> From 5,000 BDT</span>
                        </div>
                    </div>
                </div>
                <div class="city-content">
                    <p>Discover the industrial hub and gateway to the world's largest mangrove forest.</p>
                    <a href="#" class="explore-btn">Explore <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>

            <article class="city-card">
                <div class="city-image">
                    <img src="img/chittagong.jpg" alt="Chittagong city">
                    <div class="city-overlay">
                        <h3>Chittagong</h3>
                        <div class="city-meta">
                            <span><i class="fas fa-map-marker-alt"></i> Port City</span>
                            <span><i class="fas fa-dollar-sign"></i> From 5,500 BDT</span>
                        </div>
                    </div>
                </div>
                <div class="city-content">
                    <p>Explore the bustling port city with its hills, beaches and cultural heritage.</p>
                    <a href="#" class="explore-btn">Explore <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>

            <article class="city-card">
                <div class="city-image">
                    <img src="img/rangpur.jpg" alt="Rangpur city">
                    <div class="city-overlay">
                        <h3>Rangpur</h3>
                        <div class="city-meta">
                            <span><i class="fas fa-map-marker-alt"></i> Northern City</span>
                            <span><i class="fas fa-dollar-sign"></i> From 4,500 BDT</span>
                        </div>
                    </div>
                </div>
                <div class="city-content">
                    <p>Discover the agricultural heartland with its historical landmarks.</p>
                    <a href="#" class="explore-btn">Explore <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>

            <article class="city-card">
                <div class="city-image">
                    <img src="img/mymensingh.jpeg" alt="Mymensingh city">
                    <div class="city-overlay">
                        <h3>Mymensingh</h3>
                        <div class="city-meta">
                            <span><i class="fas fa-map-marker-alt"></i> Cultural Hub</span>
                            <span><i class="fas fa-dollar-sign"></i> From 4,000 BDT</span>
                        </div>
                    </div>
                </div>
                <div class="city-content">
                    <p>Explore the city of folk culture and Brahmaputra river views.</p>
                    <a href="#" class="explore-btn">Explore <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>

            <article class="city-card">
                <div class="city-image">
                    <img src="img/rajshahi.jpg" alt="Rajshahi city">
                    <div class="city-overlay">
                        <h3>Rajshahi</h3>
                        <div class="city-meta">
                            <span><i class="fas fa-map-marker-alt"></i> Silk City</span>
                            <span><i class="fas fa-dollar-sign"></i> From 4,500 BDT</span>
                        </div>
                    </div>
                </div>
                <div class="city-content">
                    <p>Known for its silk, mangoes and ancient archaeological sites.</p>
                    <a href="#" class="explore-btn">Explore <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>
        </div>
    </section>

    <section class="places container" id="places">
        <div class="section-header">
            <h1>Popular Destinations</h1>
            <p>Explore Bangladesh's most breathtaking locations</p>
        </div>

        <div class="place-grid">
            <article class="place-card">
                <img src="img/Bandarban.jpg" alt="Bandarban">
                <div class="place-info">
                    <h3>Bandarban</h3>
                    <div class="place-meta">
                        <span><i class="fas fa-map-pin"></i> Hill Tracts</span>
                        <span><i class="fas fa-clock"></i> 10 packages</span>
                    </div>
                </div>
            </article>

            <article class="place-card">
                <img src="img/coxs bazar.jpg" alt="Cox's Bazar">
                <div class="place-info">
                    <h3>Cox's Bazar</h3>
                    <div class="place-meta">
                        <span><i class="fas fa-map-pin"></i> Longest Beach</span>
                        <span><i class="fas fa-clock"></i> 12 packages</span>
                    </div>
                </div>
            </article>

            <article class="place-card">
                <img src="img/rangamati.jpg" alt="Rangamati">
                <div class="place-info">
                    <h3>Rangamati</h3>
                    <div class="place-meta">
                        <span><i class="fas fa-map-pin"></i> Lake District</span>
                        <span><i class="fas fa-clock"></i> 8 packages</span>
                    </div>
                </div>
            </article>

            <article class="place-card">
                <img src="img/sajek velly.jpg" alt="Sajek Valley">
                <div class="place-info">
                    <h3>Sajek Valley</h3>
                    <div class="place-meta">
                        <span><i class="fas fa-map-pin"></i> Hill Station</span>
                        <span><i class="fas fa-clock"></i> 7 packages</span>
                    </div>
                </div>
            </article>

            <article class="place-card">
                <img src="img/Saint-Martin.jpg" alt="Saint Martin">
                <div class="place-info">
                    <h3>Saint Martin</h3>
                    <div class="place-meta">
                        <span><i class="fas fa-map-pin"></i> Coral Island</span>
                        <span><i class="fas fa-clock"></i> 6 packages</span>
                    </div>
                </div>
            </article>

            <article class="place-card">
                <img src="img/sonargaon.jpg" alt="Sonargaon">
                <div class="place-info">
                    <h3>Sonargaon</h3>
                    <div class="place-meta">
                        <span><i class="fas fa-map-pin"></i> Ancient Capital</span>
                        <span><i class="fas fa-clock"></i> 5 packages</span>
                    </div>
                </div>
            </article>

            <article class="place-card">
                <img src="img/Paharpur Buddhist Monastery.jpg" alt="Paharpur">
                <div class="place-info">
                    <h3>Paharpur</h3>
                    <div class="place-meta">
                        <span><i class="fas fa-map-pin"></i> Buddhist Monastery</span>
                        <span><i class="fas fa-clock"></i> 4 packages</span>
                    </div>
                </div>
            </article>

            <article class="place-card">
                <img src="img/sundarban.jpg" alt="Sundarban">
                <div class="place-info">
                    <h3>Sundarban</h3>
                    <div class="place-meta">
                        <span><i class="fas fa-map-pin"></i> Mangrove Forest</span>
                        <span><i class="fas fa-clock"></i> 8 packages</span>
                    </div>
                </div>
            </article>

            <article class="place-card">
                <img src="img/Ahsan Manjil.png" alt="Ahsan Manjil">
                <div class="place-info">
                    <h3>Ahsan Manjil</h3>
                    <div class="place-meta">
                        <span><i class="fas fa-map-pin"></i> Pink Palace</span>
                        <span><i class="fas fa-clock"></i> 3 packages</span>
                    </div>
                </div>
            </article>

            <article class="place-card">
                <img src="img/srimangal.jpg" alt="Srimangal">
                <div class="place-info">
                    <h3>Srimangal</h3>
                    <div class="place-meta">
                        <span><i class="fas fa-map-pin"></i> Tea Capital</span>
                        <span><i class="fas fa-clock"></i> 5 packages</span>
                    </div>
                </div>
            </article>
        </div>
    </section>

    <!-- Seasonal Sale Banners -->
    <div class="sale-banners" id="sales">
        <!-- Summer Sale Banner -->
        <div class="sale-banner summer">
            <div class="banner-content">
                <span class="season-tag">Summer Special</span>
                <h3>Summer Holiday Sale!</h3>
                <p>Get 25% off on all beach destinations</p>
                <a href="#" class="banner-btn">Book Now</a>
            </div>
            <div class="banner-image">
                <img src="img/summersale.jpg" alt="Summer beach holiday">
            </div>
        </div>

        <!-- Winter Sale Banner -->
        <div class="sale-banner winter">
            <div class="banner-content">
                <span class="season-tag">Winter Special</span>
                <h3>Winter Getaway Deals!</h3>
                <p>Enjoy 30% off on hill stations</p>
                <a href="#" class="banner-btn">Explore Offers</a>
            </div>
            <div class="banner-image">
                <img src="img/wintersale.jpeg" alt="Winter mountain holiday">
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="footer-content container">
            <div class="footer-section">
                <h3>Roaming Routes</h3>
                <p>Your trusted partner for exploring the beauty of Bangladesh.</p>
                <div class="social-links">
                    <a href="https://www.facebook.com/tahmid.haque.335011" target="_blank"><i
                            class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/t_h_mahdi?igsh=MXY3NXVteXR2NGp6ZA==" target="_blank"><i
                            class="fab fa-instagram"></i></a>
                    <a href="https://www.linkedin.com/in/tahmid-haque-7698a1258/" target="_blank"><i
                            class="fab fa-linkedin"></i></a>
                    <a href="https://x.com/TahmidHaqu97852" target="_blank"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#cities">Cities</a></li>
                    <li><a href="#places">Destinations</a></li>
                    <li><a href="#travel">Travel Options</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Support</h3>
                <ul>
                    <li><a href="#">FAQs</a></li>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Service</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contact Info</h3>
                <ul>
                    <li><i class="fas fa-envelope"></i> Mahdihaque.24@gmail.com</li>
                    <li><i class="fas fa-phone"></i> +880 1310 692122</li>
                    <li><i class="fas fa-map-marker-alt"></i> Sylhet, Bangladesh</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2023 Roaming Routes. All rights reserved. Designed by <a
                    href="https://tahmid-haque-portfolio.netlify.app/" target="_blank">Tahmid Haque Mahdi</a></p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="script.js"></script>
</body>

</html>