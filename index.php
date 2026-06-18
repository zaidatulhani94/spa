<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HANNAN MEDISPA INTERNSHIP</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>
    <header>
        <div class="logo">
            <img src="loggo.jpg" alt="HANNAN MEDISPA">
        </div>

        <nav>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">About Us</a></li>
                <li><a href="#">Contact Us</a></li>
            </ul>
        </nav>
    </header>


    <section class="hero">
        <h1>Welcome to HANNAN MEDISPA UTARA</h1>
        <p>Hannan Medispa Utara menawarkan peluang latihan industri(internship) kepada pelajar yang ingin memperoleh
            pengalaman pratikal dalam indutri kecantikkan dan kesihatan.Program ini memberi pendedahan kepada suasana
            kerja sebenar serta membantu pelajar membina kemahiran profesional. </p>

        <div class="visi-misi-container">

            <div class="box">
                <h2>Visi</h2>
                <p>Menjadi syarikat kecantikan dengan mencapai sasaran sale 100 juta pada tahun 2026 </p>
            </div>

            <div class="box">
                <h2>Misi</h2>
                <p>1.Menggunakan mesin yang berteknologi tinggi, Menyelesaikan masalah kulit. <br>
                    2.Menyediakan rawatan dan servis berkualiti dengan harga perpatutan. <br>
                    3.Menyediakan produk kecantikan yang terbukti berkesan dari sudut saintifik.
                    
                </p>
            </div>
        </div>


        <div class="button-group">
            <button class="spa-btn" onclick="showSPA()">SPA</button>
            <button class="marketing-btn" onclick="showMarketing()">Marketing</button>
        </div>

        <div id="spaInfo" class="info-box">
            <h2>SPA Internship</h2>
            <p>Program latihan industri untuk spa, rawatan kecantikan dan penjagaan kulit.</p>
        </div>

        <div id="marketingInfo" class="info-box">
            <h2>Marketing Internship</h2>
            <p>Program latihan industri untuk pemasaran, promosi, dan strategi media sosial.</p>
        </div>

        <div id="homeInfo" class="info-box">
            <p>Klik butang SPA atau Marketing untuk melihat maklumat lanjut.</p>
        </div>

    </section>
    <script src="script.js"></script>
</body>

</html>