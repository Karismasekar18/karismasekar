<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BromoTrip - Private Bromo Tours</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navbar Section -->
    <nav class="navbar">
        <div class="navbar-container container">
            <div class="navbar-brand">
                <a href="#" class="navbar-logo">BROMO<span>TRIP</span></a>
                <div class="hamburger" id="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
            
            <ul class="navbar-menu" id="navbarMenu">
                <li class="navbar-item"><a href="#home" class="navbar-link">Home</a></li>
                <li class="navbar-item"><a href="#destinations" class="navbar-link">Destinasi</a></li>
                <li class="navbar-item"><a href="#facilities" class="navbar-link">Fasilitas</a></li>
                <li class="navbar-item"><a href="#package" class="navbar-link">Harga</a></li>
                <li class="navbar-item"><a href="#photo-package" class="navbar-link">Paket Foto</a></li>
                <li class="navbar-item"><a href="#schedule" class="navbar-link">Jadwal</a></li>
                <li class="navbar-item"><a href="#contact" class="navbar-link">Kontak</a></li>
                <li class="navbar-item"><a href="#services" class="navbar-link">Layanan</a></li>
            </ul>
        </div>
    </nav>
    <script src="js/navbar.js" defer></script>

    
    <!-- Header Section -->
    <header id="home">
        <div class="container">
            <div class="logo">BROMOTRIP</div>
            <div class="tagline">Private Trip</div>
            <h1>Explore Bromo</h1>
            <a href="form.php" class="btn">Book Now</a>
        </div>
    </header>
    
    <!-- Destinations Section -->
    <section class="destinations" id="destinations">
        <div class="container">
            <h2>Destinasi Populer</h2>
            <div class="destinations-container">

                <div class="destinations-scroll" id="destinationsScroll">
                    <!-- Item destinasi di sini -->
                    <div class="destination-item">
                        <div class="destination-image" style="background-image: url('asset/pp.jpeg');"></div>
                        <h3>Sunrise Point</h3>
                        <p>Tempat terbaik untuk menyaksikan matahari terbit dengan pemandangan Gunung Bromo yang spektakuler</p>
                    </div>
                    <div class="destination-item">
                        <div class="destination-image" style="background-image: url('asset/lembah.jpeg');"></div>
                        <h3>Lembah Widodaren</h3>
                        <p>Lembah hijau dengan pemandangan alam yang memukau dan udara yang segar</p>
                    </div>
                    <div class="destination-item">
                        <div class="destination-image" style="background-image: url('asset/kawah.jpeg');"></div>
                        <h3>Kawah Bromo</h3>
                        <p>Kawah aktif yang menjadi daya tarik utama dengan pemandangan vulkanik yang menakjubkan</p>
                    </div>
                    <div class="destination-item">
                        <div class="destination-image" style="background-image: url('asset/pasir.jpeg');"></div>
                        <h3>Pasir Berbisik</h3>
                        <p>Hamparan pasir luas yang menghasilkan suara unik ketika angin berhembus</p>
                    </div>
                    <div class="destination-item">
                        <div class="destination-image" style="background-image: url('asset/bukit.jpeg');"></div>
                        <h3>Savana/Bukit Teletubies</h3>
                        <p>Padang savana yang hijau dengan bukit-bukit kecil yang menyerupai pemandangan di film Teletubbies</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Facilities Section -->
    <section class="facilities" id="facilities">
        <div class="container">
            <h2>Fasilitas</h2>
            <div class="facilities-grid">
                <div class="facility-item">
                    <div class="facility-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <h3>Transportasi Jeep</h3>
                    <p>Jeep 4x4 dengan kondisi terbaik untuk menjelajahi Bromo</p>
                </div>
                <div class="facility-item">
                    <div class="facility-icon">
                        <i class="fas fa-hotel"></i>
                    </div>
                    <h3>Penjemputan Gratis</h3>
                    <p>Penjemputan dari hotel sekitar area Bromo</p>
                </div>
                <div class="facility-item">
                    <div class="facility-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h3>Driver Profesional</h3>
                    <p>Driver berpengalaman yang mengenal medan Bromo</p>
                </div>
                <div class="facility-item">
                    <div class="facility-icon">
                        <i class="fas fa-gas-pump"></i>
                    </div>
                    <h3>BBM</h3>
                    <p>Bahan bakar sudah termasuk dalam paket</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Package Section -->
    <section class="package" id="package">
        <div class="container">
            <h2>Paket Tour</h2>
            <div class="package-container">
                <div class="package-card">
                    <h3>Full Trip Bromo</h3>
                    <div class="price">Rp 750.000 <span>/jeep</span></div>
                    <p>Kapasitas 1-5 pax/jeep</p>
                    <div class="package-details">
                        <h4>Destinasi Trip:</h4>
                        <ul>
                            <li><i class="fas fa-check"></i> Sunrise point/Panorama/Sunset</li>
                            <li><i class="fas fa-check"></i> Widodaren</li>
                            <li><i class="fas fa-check"></i> Kawah/Pura Poten Bromo</li>
                            <li><i class="fas fa-check"></i> Pasir Berbisik</li>
                            <li><i class="fas fa-check"></i> Savana/Teletubies</li>
                        </ul>
                        <div class="ticket-info">
                            <h4>Tiket Masuk:</h4>
                            <div class="ticket-type">
                                <h5>WNI</h5>
                                <p>Rp 54.000/pax (hari kerja)</p>
                                <p>Rp 79.000/pax (hari libur)</p>
                            </div>
                            <div class="ticket-type">
                                <h5>WNA</h5>
                                <p>Rp 255.000/pax (weekday/weekend)</p>
                            </div>
                            <div class="ticket-type">
                                <h5>Retribusi Desa</h5>
                                <p>Rp 25.000-35.000/pax</p>
                            </div>
                        </div>
                    </div>
                    <a href="#contact" class="btn">Pesan Sekarang</a>
                </div>
                
                <div class="package-card highlight">
                    <h3>Premium Trip</h3>
                    <div class="price">Rp 1.250.000 <span>/jeep</span></div>
                    <p>Kapasitas 1-5 pax/jeep</p>
                    <div class="package-details">
                        <h4>Destinasi Trip:</h4>
                        <ul>
                            <li><i class="fas fa-check"></i> Semua destinasi Full Trip</li>
                            <li><i class="fas fa-check"></i> Private guide</li>
                            <li><i class="fas fa-check"></i> Makan siang included</li>
                            <li><i class="fas fa-check"></i> Dokumentasi foto gratis</li>
                        </ul>
                        <div class="ticket-info">
                            <h4>Tiket Masuk:</h4>
                            <div class="ticket-type">
                                <h5>WNI</h5>
                                <p>Rp 54.000/pax (hari kerja)</p>
                                <p>Rp 79.000/pax (hari libur)</p>
                            </div>
                            <div class="ticket-type">
                                <h5>WNA</h5>
                                <p>Rp 255.000/pax</p>
                            </div>
                        </div>
                    </div>
                    <a href="#contact" class="btn">Pesan Sekarang</a>
                </div>
                
                <div class="package-card">
                    <h3>Sunrise Special</h3>
                    <div class="price">Rp 500.000 <span>/jeep</span></div>
                    <p>Kapasitas 1-5 pax/jeep</p>
                    <div class="package-details">
                        <h4>Destinasi Trip:</h4>
                        <ul>
                            <li><i class="fas fa-check"></i> Sunrise point</li>
                            <li><i class="fas fa-check"></i> Kawah Bromo</li>
                            <li><i class="fas fa-check"></i> Pasir Berbisik</li>
                        </ul>
                        <div class="ticket-info">
                            <h4>Tiket Masuk:</h4>
                            <div class="ticket-type">
                                <h5>WNI</h5>
                                <p>Rp 54.000/pax (hari kerja)</p>
                            </div>
                        </div>
                    </div>
                    <a href="#contact" class="btn">Pesan Sekarang</a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Photo Package Section -->
    <section class="photo-package" id="photo-package">
        <div class="container">
            <h2>Paket Foto</h2>
            <div class="photo-package-grid">
                <div class="photo-card">
                    <h3>Paket Foto</h3>
                    <div class="photo-price">Rp 350.000</div>
                    <ul class="photo-features">
                        <li><i class="fas fa-check"></i> Dokumentasi foto selama trip</li>
                        <li><i class="fas fa-check"></i> 50-100 hasil foto</li>
                        <li><i class="fas fa-check"></i> Editing dasar</li>
                        <li><i class="fas fa-check"></i> File digital</li>
                    </ul>
                    <a href="#contact" class="btn">Pesan Sekarang</a>
                </div>
                <div class="photo-card">
                    <h3>Foto + Video</h3>
                    <div class="photo-price">Rp 500.000</div>
                    <ul class="photo-features">
                        <li><i class="fas fa-check"></i> Dokumentasi foto & video</li>
                        <li><i class="fas fa-check"></i> Video 1 menit</li>
                        <li><i class="fas fa-check"></i> 50-100 hasil foto</li>
                        <li><i class="fas fa-check"></i> Editing dasar</li>
                    </ul>
                    <a href="#contact" class="btn">Pesan Sekarang</a>
                </div>
                <div class="photo-card">
                    <div class="photo-badge">Recommended</div>
                    <h3>Video Premium</h3>
                    <div class="photo-price">Rp 850.000</div>
                    <ul class="photo-features">
                        <li><i class="fas fa-check"></i> Video kualitas premium</li>
                        <li><i class="fas fa-check"></i> Durasi 1-2 menit</li>
                        <li><i class="fas fa-check"></i> 50-100 hasil foto</li>
                        <li><i class="fas fa-check"></i> Editing profesional</li>
                    </ul>
                    <a href="#contact" class="btn">Pesan Sekarang</a>
                </div>
                <div class="photo-card">
                    <h3>Drone Only</h3>
                    <div class="photo-price">Rp 650.000</div>
                    <ul class="photo-features">
                        <li><i class="fas fa-check"></i> Penerbangan drone 25-30 menit</li>
                        <li><i class="fas fa-check"></i> Editing video 1-2 menit</li>
                        <li><i class="fas fa-check"></i> Hasil video HD</li>
                        <li><i class="fas fa-check"></i> 1 baterai drone</li>
                    </ul>
                    <a href="#contact" class="btn">Pesan Sekarang</a>
                </div>
                <div class="photo-card">
                    <h3>Premium + Drone</h3>
                    <div class="photo-price">Rp 850.000</div>
                    <ul class="photo-features">
                        <li><i class="fas fa-check"></i> Video premium dengan drone</li>
                        <li><i class="fas fa-check"></i> Durasi 1-2 menit</li>
                        <li><i class="fas fa-check"></i> Footage drone 25-30 menit</li>
                        <li><i class="fas fa-check"></i> Editing profesional</li>
                    </ul>
                    <a href="#contact" class="btn">Pesan Sekarang</a>
                </div>
            </div>
        </div>
    </section>
    <!-- Banner Section -->
    <section class="banner">
        <div class="banner__wrapper">
            <img src="asset/banner-1.jpg" alt="Bromo landscape 1">
            <img src="asset/banner-2.jpg" alt="Bromo landscape 2">
            <img src="asset/banner-3.jpg" alt="Bromo sunrise">
            <img src="asset/banner-4.jpg" alt="Bromo crater">
            <img src="asset/banner-5.jpg" alt="Bromo jeep tour">
            <img src="asset/banner-6.jpg" alt="Bromo savanna">
            <img src="asset/banner-7.jpg" alt="Bromo horseback riding">
            <img src="asset/banner-8.jpg" alt="Bromo viewpoint">
        </div>
    </section>
    
    <!-- Additional Services Section -->
    <section class="additional-services" id="services">
        <div class="container">
            <h2>Layanan Tambahan</h2>
            
            <!-- Picnic Packages -->
            <div class="service-category">
                <h3>Paket Piknik Bromo</h3>
                <div class="service-grid">
                    <div class="service-card">
                        <h4>Piknik Bromo</h4>
                        <div class="service-price">Rp 150.000/pax</div>
                        <p>Paket piknik dengan pemandangan Bromo</p>
                    </div>
                    <div class="service-card">
                        <h4>Paket Grill</h4>
                        <div class="service-price">Rp 150.000/pax</div>
                        <p>BBQ dengan perlengkapan lengkap</p>
                    </div>
                    <div class="service-card">
                        <h4>Paket Suki Shabu</h4>
                        <div class="service-price">Rp 150.000/pax</div>
                        <p>Hot pot dengan bahan-bahan segar</p>
                    </div>
                    <div class="service-card highlight">
                        <h4>Paket Grill & Suki Shabu</h4>
                        <div class="service-price">Rp 200.000/pax</div>
                        <p>Kombinasi BBQ dan hot pot</p>
                    </div>
                </div>
            </div>
            
            <!-- Accommodation -->
            <div class="service-category">
                <h3>Akomodasi</h3>
                <div class="service-grid">
                    <div class="service-card">
                        <h4>Vila Kamaran</h4>
                        <div class="service-price">Rp 400.000 - 500.000</div>
                        <p>Vila sederhana dengan fasilitas dasar</p>
                    </div>
                    <div class="service-card highlight">
                        <h4>Vila Rumahan</h4>
                        <div class="service-price">Rp 800.000 - 1.000.000</div>
                        <p>Vila mewah dengan fasilitas lengkap</p>
                    </div>
                </div>
            </div>
            
            <!-- Activity Rentals -->
            <div class="service-category">
                <h3>Sewa Aktivitas</h3>
                <div class="service-grid">
                    <div class="service-card">
                        <h4>Sewa Kuda</h4>
                        <div class="service-price">Rp 150.000 - 350.000</div>
                        <p>Menjelajahi Bromo dengan kuda</p>
                    </div>
                    <div class="service-card">
                        <h4>Motor Cross</h4>
                        <div class="service-price">Rp 350.000</div>
                        <p>Petualangan off-road di sekitar Bromo</p>
                    </div>
                </div>
            </div>
        </div>
    </section><!-- Additional Services Section -->
    
    <!-- Schedule Section -->
    <section class="schedule" id="schedule">
        <div class="container">
            <h2>Jadwal Pemberangkatan</h2>
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Aktivitas</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>02:00 - 03:00</td>
                        <td>Prepare and On the way Sunrise Point</td>
                    </tr>
                    <tr>
                        <td>03:00 - 04:30</td>
                        <td>Free time at coffeeshop</td>
                    </tr>
                    <tr>
                        <td>04:30 - 06:00</td>
                        <td>Seeing Sunrise at sunrise point</td>
                    </tr>
                    <tr>
                        <td>06:00 - 06:30</td>
                        <td>Back to Jeep and on the way Widodaren</td>
                    </tr>
                    <tr>
                        <td>06:30 - 06:45</td>
                        <td>Go to Bromo Creater</td>
                    </tr>
                    <tr>
                        <td>06:45 - 08:00</td>
                        <td>Free time at Bromo Creater</td>
                    </tr>
                    <tr>
                        <td>08:00 - 09:00</td>
                        <td>Go to savana</td>
                    </tr>
                    <tr>
                        <td>09:00 - 10:00</td>
                        <td>Go to wispering sand</td>
                    </tr>
                    <tr>
                        <td>10:00</td>
                        <td>Back to parking area</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
    
    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="container">
            <h2>Contact Person</h2>
            <div class="contact-number">
                <a href="tel:6282234876509">0822–3487–6509</a>
            </div>
            <a href="https://wa.me/6282234876509" class="btn">WhatsApp Now</a>
        </div>
    </section>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // === Navbar Hamburger Menu ===
    const hamburger = document.getElementById('hamburger');
    const navbarMenu = document.getElementById('navbarMenu');

    if (hamburger && navbarMenu) {
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navbarMenu.classList.toggle('active');
        });
    }

    // === Destination Scroll Functionality (manual + auto) ===
    const scrollLeft = document.getElementById('scrollLeft');
    const scrollRight = document.getElementById('scrollRight');
    const destinationsScroll = document.getElementById('destinationsScroll');

    if (scrollLeft && scrollRight && destinationsScroll) {
        // Fungsi untuk menentukan seberapa jauh scroll berdasarkan ukuran layar
        const getScrollAmount = () => {
            if (window.innerWidth >= 1200) return 400;
            if (window.innerWidth >= 768) return 300;
            return 200;
        };

        // Auto-scroll interval
        const autoScrollInterval = setInterval(() => {
            destinationsScroll.scrollBy({
                left: getScrollAmount(),
                behavior: 'smooth'
            });
        }, 4000);

        // Fungsi untuk menghentikan auto-scroll saat klik tombol
        const stopAutoScroll = () => clearInterval(autoScrollInterval);

        // Tombol scroll manual
        scrollLeft.addEventListener('click', () => {
            stopAutoScroll();
            destinationsScroll.scrollBy({
                left: -getScrollAmount(),
                behavior: 'smooth'
            });
        });

        scrollRight.addEventListener('click', () => {
            stopAutoScroll();
            destinationsScroll.scrollBy({
                left: getScrollAmount(),
                behavior: 'smooth'
            });
        });
    }

    // === Banner Animation (autoscroll horizontal gambar) ===
    const bannerWrapper = document.querySelector('.banner__wrapper');
    if (bannerWrapper) {
        const images = bannerWrapper.querySelectorAll('img');

        // Clone semua gambar dan tambahkan ke wrapper
        images.forEach(img => {
            const clone = img.cloneNode(true);
            bannerWrapper.appendChild(clone);
        });

        // Atur lebar wrapper
        bannerWrapper.style.width = 'max-content';

        // Hitung durasi animasi berdasarkan jumlah gambar
        const duration = images.length * 3; // 3 detik per gambar

        // Animasi CSS
        const style = document.createElement('style');
        style.textContent = `
            @keyframes scroll-left {
                0% { transform: translateX(0); }
                100% { transform: translateX(-50%); }
            }
            .banner__wrapper { 
                animation: scroll-left ${duration}s linear infinite; 
                display: flex;
            }
            .banner__wrapper img {
                flex-shrink: 0;
            }
        `;
        document.head.appendChild(style);

        // Pastikan overflow hidden pada container
        bannerWrapper.parentNode.style.overflow = 'hidden';
        bannerWrapper.parentNode.style.display = 'flex';
    }
});
</script>


</body>
</html>