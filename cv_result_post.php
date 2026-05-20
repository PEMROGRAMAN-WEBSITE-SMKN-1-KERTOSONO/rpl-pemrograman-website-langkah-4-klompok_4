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