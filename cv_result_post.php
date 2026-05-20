<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil CV - POST Method</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .header {
            background: #2c3e50;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .cv-content {
            padding: 30px;
        }
        .section {
            margin-bottom: 25px;
            border-bottom: 2px solid #ecf0f1;
            padding-bottom: 15px;
        }
        .section-title {
            font-size: 20px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 15px;
            border-left: 5px solid #667eea;
            padding-left: 15px;
        }
        .info-row {
            display: flex;
            margin-bottom: 10px;
        }
        .info-label {
            font-weight: bold;
            width: 150px;
            color: #555;
        }
        .info-value {
            flex: 1;
            color: #333;
        }
        .btn-back {
            display: inline-block;
            background: #3498db;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 20px;
            transition: background 0.3s;
        }
        .btn-back:hover {
            background: #2980b9;
        }
        .footer {
            text-align: center;
            padding: 20px;
            background: #ecf0f1;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1> Curriculum Vitae</h1>
            <p>Dibuat menggunakan metode POST</p>
        </div>
        <div class="cv-content"> 
        <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $nama = htmlspecialchars($_POST['nama'] ?? '');
                $jenis_kelamin = htmlspecialchars($_POST['jenis_kelamin'] ?? '');
                $email = htmlspecialchars($_POST['email'] ?? '');
                $telepon = htmlspecialchars($_POST['telepon'] ?? '');
                $ttl = htmlspecialchars($_POST['ttl'] ?? '');
                $alamat = htmlspecialchars($_POST['alamat'] ?? '');
                $pendidikan = htmlspecialchars($_POST['pendidikan'] ?? '');
                $pengalaman = htmlspecialchars($_POST['pengalaman'] ?? '');
                $skills = htmlspecialchars($_POST['skills'] ?? '');
            ?>
            
            <div class="section">
                <div class="section-title">Data Pribadi</div>
                <div class="info-row">
                    <div class="info-label">Nama Lengkap</div>
                    <div class="info-value"><?php echo $nama ?: '-'; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Jenis Kelamin</div>
                    <div class="info-value"><?php echo $jenis_kelamin ?: '-'; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Tempat, Tgl Lahir</div>
                    <div class="info-value"><?php echo $ttl ?: '-'; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Alamat</div>
                    <div class="info-value"><?php echo nl2br($alamat) ?: '-'; ?></div>
                </div>
            </div>

            <div class="section">
                <div class="section-title">Kontak</div>
                <div class="info-row">
                    <div class="info-label">Email</div>
                    <div class="info-value"><?php echo $email ?: '-'; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Telepon</div>
                    <div class="info-value"><?php echo $telepon ?: '-'; ?></div>
                </div>
            </div>

            <div class="section">
                <div class="section-title">Pendidikan</div>
                <div class="info-value"><?php echo nl2br($pendidikan) ?: '-'; ?></div>
            </div>

            <div class="section">
                <div class="section-title">Pengalaman Kerja</div>
                <div class="info-value"><?php echo nl2br($pengalaman) ?: 'Belum ada pengalaman'; ?></div>
            </div>

            <div class="section">
                <div class="section-title">Keterampilan</div>
                <div class="info-value"><?php echo nl2br($skills) ?: 'Belum ada keterampilan yang ditambahkan'; ?></div>
            </div>

            <?php 
            } else {
                echo '<div style="color: red; text-align: center;">Akses tidak valid. Silakan isi form terlebih dahulu.</div>';
            }
            ?>
            
            <div style="text-align: center;">
                <a href="cv_form_post.html" class="btn-back">← Kembali ke Form</a>
            </div>
        </div>
        <div class="footer">
            <strong>Data dikirim dengan metode POST</strong> - Data tidak terlihat di URL
        </div>
    </div>
</body>
</html>