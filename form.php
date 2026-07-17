<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BromoTrip</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #fff;
            color: #333;
        }

        header {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://source.unsplash.com/1600x900/?bromo,mountain') no-repeat center center/cover;
            color: white;
            text-align: center;
            padding: 80px 20px;
        }

        .logo {
            font-size: 2.5em;
            font-weight: bold;
            color: orange;
        }

        .tagline {
            font-style: italic;
            font-size: 1.2em;
            margin-bottom: 15px;
        }

        header h1 {
            font-size: 3em;
            margin-top: 10px;
        }

        .btn {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 25px;
            background: orange;
            color: white;
            text-decoration: none;
            border-radius: 30px;
            transition: background 0.3s ease;
        }

        .btn:hover {
            background: darkorange;
        }

        #contact {
            padding: 60px 20px;
            background: #f9f9f9;
        }

        #contact h2 {
            text-align: center;
            font-size: 2em;
            margin-bottom: 30px;
            color: #333;
        }

        form {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 10px;
        }

        label {
            font-weight: 500;
            display: block;
            margin-top: 15px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-family: inherit;
        }

        button {
            background: orange;
            color: white;
            border: none;
            margin-top: 20px;
            font-weight: bold;
            padding: 12px;
            border-radius: 8px;
            width: 100%;
            transition: background 0.3s ease;
        }

        button:hover {
            background: darkorange;
            cursor: pointer;
        }

        #pdf-container {
            display: none;
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 10px;
        }

        .pdf-header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid orange;
        }

        .pdf-header h2 {
            color: orange;
            margin: 0;
        }

        .pdf-content {
            margin-top: 20px;
        }

        .pdf-row {
            display: flex;
            margin-bottom: 10px;
        }

        .pdf-label {
            font-weight: bold;
            width: 200px;
        }

        @media (max-width: 600px) {
            header h1 {
                font-size: 2em;
            }

            .btn {
                padding: 10px 20px;
            }
            
            .pdf-row {
                flex-direction: column;
            }
            
            .pdf-label {
                width: 100%;
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>

<header id="home">
    <div class="container">
        <div class="logo">BROMOTRIP</div>
        <div class="tagline">Private Trip</div>
        <h1>Explore Bromo</h1>
        <a href="#contact" class="btn">Book Now</a>
    </div>
</header>

<section id="contact">
    <h2>Form Pemesanan</h2>
    <form id="booking-form" method="post" action="process_booking.php">
        <label>Nama:</label>
        <input type="text" id="nama" required>

        <label>Email:</label>
        <input type="email" id="email" required>

        <label>No. Telepon:</label>
        <input type="text" id="telepon" required>

        <label>Tanggal Keberangkatan:</label>
        <input type="date" id="tanggal" required>

        <label>Catatan Tambahan:</label>
        <textarea id="catatan" rows="4"></textarea>

        <button type="button" onclick="generatePDF()">Kirim Pemesanan via WhatsApp</button>
    </form>
    
    <div id="pdf-container">
        <div class="pdf-header">
            <h2>BROMOTRIP</h2>
            <p>Konfirmasi Pemesanan</p>
        </div>
        <div class="pdf-content" id="pdf-content">
            <!-- Konten PDF akan diisi oleh JavaScript -->
        </div>
    </div>
</section>

<script>
    // Inisialisasi jsPDF
    const { jsPDF } = window.jspdf;
    
    function generatePDF() {
        // Ambil nilai dari form
        const nama = document.getElementById('nama').value.trim();
        const email = document.getElementById('email').value.trim();
        const telepon = document.getElementById('telepon').value.trim();
        const tanggal = document.getElementById('tanggal').value.trim();
        const catatan = document.getElementById('catatan').value.trim();

        // Validasi form
        if (!nama || !email || !telepon || !tanggal) {
            alert("Silakan lengkapi semua data wajib terlebih dahulu.");
            return;
        }

        // Format tanggal untuk tampilan
        const formattedDate = new Date(tanggal).toLocaleDateString('id-ID', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });

        // Isi konten PDF
        const pdfContent = document.getElementById('pdf-content');
        pdfContent.innerHTML = `
            <div class="pdf-row">
                <div class="pdf-label">Nama:</div>
                <div>${nama}</div>
            </div>
            <div class="pdf-row">
                <div class="pdf-label">Email:</div>
                <div>${email}</div>
            </div>
            <div class="pdf-row">
                <div class="pdf-label">No. Telepon:</div>
                <div>${telepon}</div>
            </div>
            <div class="pdf-row">
                <div class="pdf-label">Tanggal Keberangkatan:</div>
                <div>${formattedDate}</div>
            </div>
            <div class="pdf-row">
                <div class="pdf-label">Catatan Tambahan:</div>
                <div>${catatan || "-"}</div>
            </div>
            <div style="margin-top: 30px; text-align: center; font-style: italic;">
                Terima kasih telah memesan BromoTrip. Tim kami akan segera menghubungi Anda untuk konfirmasi.
            </div>
        `;

        // Tampilkan container PDF untuk rendering
        document.getElementById('pdf-container').style.display = 'block';
        
        // Buat PDF menggunakan html2canvas dan jsPDF
        html2canvas(document.getElementById('pdf-container')).then(canvas => {
            const imgData = canvas.toDataURL('image/png');
            const pdf = new jsPDF('p', 'mm', 'a4');
            const imgWidth = 210; // A4 width in mm
            const imgHeight = canvas.height * imgWidth / canvas.width;
            
            pdf.addImage(imgData, 'PNG', 0, 0, imgWidth, imgHeight);
            
            // Simpan PDF
            const pdfBlob = pdf.output('blob');
            const pdfUrl = URL.createObjectURL(pdfBlob);
            
            // Kirim ke WhatsApp
            sendToWhatsApp(pdfUrl, nama, email, telepon, formattedDate, catatan);
        });
    }
    
    function sendToWhatsApp(pdfUrl, nama, email, telepon, tanggal, catatan) {
        const nomorWA = "6282234876509"; // Ganti dengan nomor admin
        
        // Buat pesan teks untuk WhatsApp
        const pesan = 
`Halo BromoTrip!

Saya ingin melakukan pemesanan dengan rincian:
----------------------------
Nama : ${nama}
Email : ${email}
No. Telepon : ${telepon}
Tanggal Keberangkatan : ${tanggal}
Catatan Tambahan : ${catatan || "-"}
----------------------------

Saya telah melampirkan detail pemesanan dalam format PDF.

Terima Kasih.`;

        // Buka WhatsApp dengan pesan dan lampiran PDF
        const whatsappUrl = `https://wa.me/${nomorWA}?text=${encodeURIComponent(pesan)}`;
        
        // Buka WhatsApp di tab baru
        window.open(whatsappUrl, '_blank');
        
        // Setelah beberapa detik, coba buka PDF (tidak semua browser mendukung langsung)
        setTimeout(() => {
            window.open(pdfUrl, '_blank');
        }, 1000);
        
        // Reset form
        document.getElementById('booking-form').reset();
        document.getElementById('pdf-container').style.display = 'none';
    }
</script>

</body>
</html>