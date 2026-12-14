<?php
/**
 * Bagian bawah halaman modul Mahasiswa (penutup layout, toast, variabel sesi, dan script).
 * Variabel yang dipakai: $mahasiswa (array akun login), $scriptHalaman (string).
 */
use App\Core\Session;

$h = fn(string $t): string => htmlspecialchars($t, ENT_QUOTES, 'UTF-8');
$loginData = [
    'id'    => $mahasiswa['id'],
    'nama'  => $mahasiswa['nama'],
    'nim'   => $mahasiswa['nomor_induk'],
    'email' => $mahasiswa['email'],
    'csrf'  => Session::csrfToken(),
];
?>
        </main>
        <footer id="footer"></footer>
    </div>
    <div id="toast"></div>

    <script>
        window.MAHASISWA_LOGIN = <?= json_encode($loginData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
    <script src="../assets/js/jquery-3.7.1.min.js"></script>
    <script src="assets/js/data.js"></script>
    <script src="assets/js/helpers.js"></script>
    <script src="assets/js/app.js"></script>
    <script src="assets/js/pages/<?= $h($scriptHalaman) ?>"></script>
</body>
</html>
