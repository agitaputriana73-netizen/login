<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$success = "";
$error   = "";

// ========================
// CREATE - Tambah Siswa
// ========================
if (isset($_POST['tambah'])) {
    $nama    = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $nisn    = mysqli_real_escape_string($conn, trim($_POST['nisn']));
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan']);

    $cek = mysqli_query($conn, "SELECT id FROM nama_siswa WHERE nisn = '$nisn'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "NISN sudah terdaftar! Periksa kembali~ 🙈";
    } elseif (empty($nama) || empty($nisn) || empty($jurusan)) {
        $error = "Semua kolom wajib diisi! 📝";
    } else {
        $q = "INSERT INTO nama_siswa (nama, nisn, jurusan) VALUES ('$nama', '$nisn', '$jurusan')";
        if (mysqli_query($conn, $q)) {
            $success = "Siswa <b>$nama</b> berhasil ditambahkan! 🎉";
        } else {
            $error = "Gagal menambahkan: " . mysqli_error($conn);
        }
    }
}

// ========================
// UPDATE - Edit Siswa
// ========================
if (isset($_POST['update'])) {
    $id      = (int)$_POST['id'];
    $nama    = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $nisn    = mysqli_real_escape_string($conn, trim($_POST['nisn']));
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan']);

    $cek = mysqli_query($conn, "SELECT id FROM nama_siswa WHERE nisn = '$nisn' AND id != $id");
    if (mysqli_num_rows($cek) > 0) {
        $error = "NISN sudah digunakan siswa lain! 🙈";
    } else {
        $q = "UPDATE nama_siswa SET nama='$nama', nisn='$nisn', jurusan='$jurusan' WHERE id=$id";
        if (mysqli_query($conn, $q)) {
            $success = "Data <b>$nama</b> berhasil diperbarui! ✏️";
        } else {
            $error = "Gagal update: " . mysqli_error($conn);
        }
    }
}

// ========================
// DELETE - Hapus Siswa
// ========================
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    // Ambil nama dulu untuk pesan
    $cek_nama = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama FROM nama_siswa WHERE id=$id"));
    if (mysqli_query($conn, "DELETE FROM nama_siswa WHERE id=$id")) {
        $success = "Data <b>" . htmlspecialchars($cek_nama['nama']) . "</b> berhasil dihapus! 🗑️";
    } else {
        $error = "Gagal menghapus: " . mysqli_error($conn);
    }
}

// Data mode edit
$editData = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM nama_siswa WHERE id=$id");
    $editData = mysqli_fetch_assoc($res);
}

// Ambil profil admin (tabel admin)
$admin_info = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM admin WHERE username = '" . mysqli_real_escape_string($conn, $_SESSION['username']) . "'")
);

// Statistik (tabel nama_siswa)
$total_siswa = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM nama_siswa"));

// Jurusan terbanyak
$jur_result = mysqli_query($conn, "SELECT jurusan, COUNT(*) as total FROM nama_siswa GROUP BY jurusan ORDER BY total DESC LIMIT 1");
$top_jurusan = ($jur_result && mysqli_num_rows($jur_result) > 0) ? mysqli_fetch_assoc($jur_result)['jurusan'] : '-';

// List semua jurusan unik
$jur_list_result = mysqli_query($conn, "SELECT DISTINCT jurusan FROM nama_siswa ORDER BY jurusan");
$jurusan_options_db = [];
while ($j = mysqli_fetch_assoc($jur_list_result)) {
    $jurusan_options_db[] = $j['jurusan'];
}

$jurusan_default = ['Teknik Komputer & Jaringan','Rekayasa Perangkat Lunak','Multimedia','Akuntansi','Administrasi Perkantoran','Desain Komunikasi Visual','Teknik Otomotif'];
$all_jurusan = array_unique(array_merge($jurusan_default, $jurusan_options_db));
sort($all_jurusan);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🌸 Dashboard — Portal Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Nunito', sans-serif; box-sizing: border-box; }
        body { background: #f3f0ff; min-height: 100vh; }

        /* ====== NAVBAR ====== */
        .topbar {
            background: linear-gradient(135deg, #a29bfe 0%, #fd79a8 100%);
            box-shadow: 0 4px 24px rgba(162,155,254,0.45);
            padding: 0;
            position: sticky; top: 0; z-index: 100;
        }
        .topbar-inner {
            max-width: 1200px; margin: 0 auto;
            padding: 14px 24px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .brand {
            font-weight: 900; font-size: 1.25rem; color: white;
            display: flex; align-items: center; gap: 10px;
        }
        .brand-badge {
            background: rgba(255,255,255,0.22); border-radius: 12px;
            padding: 4px 12px; font-size: 0.72rem; font-weight: 700;
            letter-spacing: 1px; text-transform: uppercase;
        }
        .topbar-right { display: flex; align-items: center; gap: 10px; }
        .admin-chip {
            background: rgba(255,255,255,0.22); border-radius: 50px;
            padding: 7px 18px; color: white; font-weight: 700; font-size: 0.86rem;
            display: flex; align-items: center; gap: 8px;
        }
        .admin-chip .dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: #55efc4; box-shadow: 0 0 6px #55efc4;
        }
        .btn-out {
            background: rgba(255,255,255,0.18); border: 2px solid rgba(255,255,255,0.4);
            border-radius: 50px; color: white; font-weight: 700; font-size: 0.84rem;
            padding: 7px 20px; text-decoration: none; transition: all 0.3s;
            display: flex; align-items: center; gap: 6px;
        }
        .btn-out:hover { background: white; color: #fd79a8; border-color: white; }

        /* ====== MAIN ====== */
        .main { max-width: 1200px; margin: 32px auto; padding: 0 24px; }

        /* ====== ADMIN PROFILE CARD ====== */
        .profile-card {
            background: white;
            border-radius: 24px;
            padding: 24px 28px;
            margin-bottom: 28px;
            box-shadow: 0 4px 20px rgba(162,155,254,0.13);
            display: flex; align-items: center; gap: 20px;
            position: relative; overflow: hidden;
            border-left: 6px solid #a29bfe;
        }
        .profile-card::after {
            content: '👩‍💼';
            position: absolute; right: 24px; top: 50%;
            transform: translateY(-50%); font-size: 5rem; opacity: 0.07;
        }
        .profile-avatar {
            width: 60px; height: 60px; border-radius: 18px;
            background: linear-gradient(135deg, #a29bfe, #fd79a8);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.6rem; flex-shrink: 0;
            box-shadow: 0 6px 16px rgba(162,155,254,0.4);
        }
        .profile-name { font-size: 1.15rem; font-weight: 900; color: #2d3436; margin-bottom: 3px; }
        .profile-role {
            display: inline-block; background: linear-gradient(135deg, #a29bfe, #6c5ce7);
            color: white; border-radius: 8px; padding: 2px 12px;
            font-size: 0.72rem; font-weight: 800; letter-spacing: 0.5px;
            text-transform: uppercase; margin-bottom: 10px;
        }
        .profile-meta { display: flex; gap: 12px; flex-wrap: wrap; }
        .meta-pill {
            background: #f3f0ff; color: #6c5ce7; border-radius: 30px;
            padding: 4px 14px; font-size: 0.78rem; font-weight: 700;
            display: flex; align-items: center; gap: 5px;
        }

        /* ====== STAT CARDS ====== */
        .stat-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 28px; }
        .stat-card {
            border-radius: 20px; padding: 22px 24px; color: white;
            position: relative; overflow: hidden;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1); transition: transform 0.3s;
        }
        .stat-card:hover { transform: translateY(-5px); }
        .sc-1 { background: linear-gradient(135deg, #fd79a8, #e84393); }
        .sc-2 { background: linear-gradient(135deg, #a29bfe, #6c5ce7); }
        .sc-3 { background: linear-gradient(135deg, #fdcb6e, #e17055); }
        .stat-num   { font-size: 2.4rem; font-weight: 900; line-height: 1; }
        .stat-lbl   { font-size: 0.82rem; font-weight: 700; opacity: 0.85; margin-top: 4px; }
        .stat-ico   {
            position: absolute; right: 18px; top: 50%; transform: translateY(-50%);
            font-size: 3.2rem; opacity: 0.18;
        }
        @media (max-width: 768px) { .stat-grid { grid-template-columns: 1fr; } }

        /* ====== SECTION CARD ====== */
        .scard {
            background: white; border-radius: 24px;
            box-shadow: 0 4px 20px rgba(162,155,254,0.11);
            margin-bottom: 28px; overflow: hidden;
        }
        .scard-head {
            padding: 18px 24px; border-bottom: 2px solid #f3f0ff;
            display: flex; align-items: center; gap: 12px;
        }
        .scard-head h5 { font-weight: 900; margin: 0; font-size: 1rem; }
        .ico-box {
            width: 40px; height: 40px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center; font-size: 1.1rem;
        }
        .ico-purple { background: #ede8ff; }
        .ico-pink   { background: #ffe0f0; }
        .scard-body { padding: 26px; }

        /* ====== FORM ====== */
        .form-label { font-weight: 800; font-size: 0.8rem; color: #636e72; letter-spacing: 0.3px; margin-bottom: 7px; }
        .form-control, .form-select {
            border-radius: 12px; border: 2.5px solid #ede8ff;
            padding: 11px 14px; font-size: 0.9rem; font-weight: 600;
            transition: all 0.3s; background: #fafafa; color: #2d3436;
        }
        .form-control:focus, .form-select:focus {
            border-color: #a29bfe; box-shadow: 0 0 0 4px rgba(162,155,254,0.14);
            background: white; outline: none;
        }
        .form-control::placeholder { color: #c8c2de; font-weight: 500; }

        .btn-add {
            background: linear-gradient(135deg, #a29bfe, #6c5ce7);
            border: none; border-radius: 13px; color: white; font-weight: 900;
            padding: 11px 0; font-size: 0.92rem; width: 100%;
            box-shadow: 0 5px 18px rgba(108,92,231,0.35);
            cursor: pointer; transition: all 0.3s; letter-spacing: 0.3px;
        }
        .btn-add:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(108,92,231,0.45); }

        .btn-save {
            background: linear-gradient(135deg, #ffeaa7, #fdcb6e);
            border: none; border-radius: 13px; color: #2d3436; font-weight: 900;
            padding: 11px 0; font-size: 0.92rem; width: 100%;
            box-shadow: 0 5px 18px rgba(253,203,110,0.35);
            cursor: pointer; transition: all 0.3s;
        }
        .btn-save:hover { transform: translateY(-2px); }

        /* Edit banner */
        .edit-banner {
            background: linear-gradient(135deg, #fff7e0, #ffeaa7);
            border: 2px solid #fdcb6e; border-radius: 14px;
            padding: 12px 18px; margin-bottom: 20px;
            display: flex; align-items: center; gap: 10px;
        }
        .edit-banner span { font-weight: 800; color: #6c5ce7; font-size: 0.88rem; flex: 1; }
        .btn-cancel {
            background: white; border: 2px solid #fdcb6e; border-radius: 10px;
            color: #636e72; font-weight: 700; font-size: 0.78rem;
            padding: 5px 14px; text-decoration: none; transition: all 0.3s;
        }
        .btn-cancel:hover { background: #fdcb6e; color: #2d3436; }

        /* ====== TABLE ====== */
        .table-cute {
            width: 100%; border-collapse: separate; border-spacing: 0 7px; font-size: 0.88rem;
        }
        .table-cute thead th {
            background: #f3f0ff; color: #6c5ce7;
            font-weight: 900; font-size: 0.74rem;
            text-transform: uppercase; letter-spacing: 0.8px;
            padding: 13px 18px; border: none;
        }
        .table-cute thead th:first-child { border-radius: 14px 0 0 14px; }
        .table-cute thead th:last-child  { border-radius: 0 14px 14px 0; }
        .table-cute tbody tr {
            background: white;
            box-shadow: 0 2px 10px rgba(162,155,254,0.09);
            transition: all 0.25s;
        }
        .table-cute tbody tr:hover {
            box-shadow: 0 6px 20px rgba(162,155,254,0.22);
            transform: translateY(-2px);
        }
        .table-cute tbody td {
            padding: 14px 18px; vertical-align: middle; border: none; color: #2d3436;
        }
        .table-cute tbody td:first-child { border-radius: 14px 0 0 14px; }
        .table-cute tbody td:last-child  { border-radius: 0 14px 14px 0; }

        /* Row number bubble */
        .row-num {
            width: 30px; height: 30px; border-radius: 50%;
            background: linear-gradient(135deg, #a29bfe, #6c5ce7);
            color: white; font-weight: 900; font-size: 0.78rem;
            display: inline-flex; align-items: center; justify-content: center;
        }

        /* NISN badge */
        .badge-nisn {
            background: #f3f0ff; color: #6c5ce7; border-radius: 8px;
            padding: 4px 11px; font-weight: 800; font-size: 0.78rem;
            letter-spacing: 0.5px;
        }

        /* Jurusan badge */
        .badge-jurusan {
            border-radius: 10px; padding: 5px 13px;
            font-weight: 800; font-size: 0.74rem; letter-spacing: 0.3px;
        }
        .jur-tkj  { background: #e8f4fd; color: #0984e3; }
        .jur-rpl  { background: #e8fff0; color: #00b894; }
        .jur-mm   { background: #fff0f3; color: #fd79a8; }
        .jur-ak   { background: #fff7e0; color: #e17055; }
        .jur-ap   { background: #ede8ff; color: #6c5ce7; }
        .jur-dkv  { background: #fde8ff; color: #a855f7; }
        .jur-oto  { background: #e8f8f5; color: #00b894; }
        .jur-lain { background: #f0f0f0; color: #636e72; }

        /* Action buttons */
        .btn-edit {
            background: linear-gradient(135deg, #ffeaa7, #fdcb6e);
            border: none; border-radius: 10px; color: #2d3436;
            font-size: 0.78rem; font-weight: 800; padding: 7px 14px;
            text-decoration: none; display: inline-flex; align-items: center; gap: 4px;
            transition: all 0.25s;
        }
        .btn-edit:hover { transform: translateY(-2px); box-shadow: 0 4px 14px rgba(253,203,110,0.5); color: #2d3436; }
        .btn-del {
            background: linear-gradient(135deg, #ff7675, #d63031);
            border: none; border-radius: 10px; color: white;
            font-size: 0.78rem; font-weight: 800; padding: 7px 14px;
            text-decoration: none; display: inline-flex; align-items: center; gap: 4px;
            transition: all 0.25s;
        }
        .btn-del:hover { transform: translateY(-2px); box-shadow: 0 4px 14px rgba(214,48,49,0.4); color: white; }

        /* Alerts */
        .alert-ok {
            background: linear-gradient(135deg, #e8fff0, #d4fce4);
            border: 2px solid #00b894; border-radius: 14px;
            color: #00856f; font-weight: 700; padding: 13px 18px;
            margin-bottom: 22px; display: flex; align-items: center; gap: 10px;
        }
        .alert-err {
            background: linear-gradient(135deg, #fff0f0, #fce4e4);
            border: 2px solid #d63031; border-radius: 14px;
            color: #c0392b; font-weight: 700; padding: 13px 18px;
            margin-bottom: 22px; display: flex; align-items: center; gap: 10px;
        }

        /* Empty state */
        .empty { text-align: center; padding: 50px 20px; color: #b2bec3; }
        .empty .e-ico { font-size: 3.5rem; margin-bottom: 14px; }
        .empty p { font-weight: 700; font-size: 0.9rem; margin: 0; }

        /* Total badge */
        .count-badge {
            margin-left: auto;
            background: #ffe0f0; color: #fd79a8;
            border-radius: 12px; padding: 5px 16px;
            font-weight: 900; font-size: 0.82rem;
        }

        /* Search box */
        .search-wrap { position: relative; }
        .search-wrap .si { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #b2bec3; }
        .search-input {
            border-radius: 12px; border: 2.5px solid #ede8ff;
            padding: 9px 14px 9px 40px; font-size: 0.88rem; font-weight: 600;
            transition: all 0.3s; background: #fafafa; width: 100%;
        }
        .search-input:focus { border-color: #fd79a8; box-shadow: 0 0 0 4px rgba(253,121,168,0.1); outline: none; }
    </style>
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
    <div class="topbar-inner">
        <div class="brand">
            <span style="font-size:1.5rem;">🌸</span>
            Portal Sekolah
            <span class="brand-badge">Admin</span>
        </div>
        <div class="topbar-right">
            <div class="admin-chip">
                <span class="dot"></span>
                <?= $admin_info ? htmlspecialchars($admin_info['nama']) : htmlspecialchars($_SESSION['username']) ?>
            </div>
            <a href="logout.php" class="btn-out">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>
</div>

<!-- MAIN -->
<div class="main">

    <!-- ALERTS -->
    <?php if ($success): ?>
        <div class="alert-ok">✅ <span><?= $success ?></span></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert-err">❌ <span><?= $error ?></span></div>
    <?php endif; ?>

    <!-- PROFIL ADMIN (data dari tabel `admin`) -->
    <?php if ($admin_info): ?>
    <div class="profile-card">
        <div class="profile-avatar">👩‍💼</div>
        <div>
            <div class="profile-name"><?= htmlspecialchars($admin_info['nama']) ?></div>
            <div class="profile-role">Administrator</div>
            <div class="profile-meta">
                <span class="meta-pill"><i class="bi bi-envelope-fill"></i><?= htmlspecialchars($admin_info['email']) ?></span>
                <span class="meta-pill"><i class="bi bi-geo-alt-fill"></i><?= htmlspecialchars($admin_info['alamat']) ?></span>
                <span class="meta-pill"><i class="bi bi-person-badge"></i>@<?= htmlspecialchars($admin_info['username']) ?></span>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- STAT CARDS (data dari tabel `nama_siswa`) -->
    <div class="stat-grid">
        <div class="stat-card sc-1">
            <div class="stat-num"><?= $total_siswa ?></div>
            <div class="stat-lbl">Total Siswa Terdaftar</div>
            <div class="stat-ico">🎒</div>
        </div>
        <div class="stat-card sc-2">
            <?php
            $total_jurusan = mysqli_num_rows(mysqli_query($conn, "SELECT DISTINCT jurusan FROM nama_siswa"));
            ?>
            <div class="stat-num"><?= $total_jurusan ?></div>
            <div class="stat-lbl">Jurusan Tersedia</div>
            <div class="stat-ico">📚</div>
        </div>
        <div class="stat-card sc-3">
            <div class="stat-num" style="font-size:1.1rem;line-height:1.4;"><?= htmlspecialchars($top_jurusan) ?></div>
            <div class="stat-lbl">Jurusan Terbanyak</div>
            <div class="stat-ico">🏆</div>
        </div>
    </div>

    <!-- FORM TAMBAH / EDIT SISWA (operasi CRUD pada tabel `nama_siswa`) -->
    <div class="scard">
        <div class="scard-head">
            <div class="ico-box ico-purple"><?= $editData ? '✏️' : '➕' ?></div>
            <h5 style="color:#6c5ce7;"><?= $editData ? 'Edit Data Siswa' : 'Tambah Siswa Baru' ?></h5>
        </div>
        <div class="scard-body">

            <?php if ($editData): ?>
            <div class="edit-banner">
                <span>✏️ Mode Edit &nbsp;—&nbsp; <b><?= htmlspecialchars($editData['nama']) ?></b></span>
                <a href="dashboard.php" class="btn-cancel">✖ Batal</a>
            </div>
            <?php endif; ?>

            <form method="POST" action="dashboard.php">
                <?php if ($editData): ?>
                    <input type="hidden" name="id" value="<?= $editData['id'] ?>">
                <?php endif; ?>

                <div class="row g-3 align-items-end">
                    <!-- Nama -->
                    <div class="col-md-4">
                        <label class="form-label">👤 NAMA LENGKAP</label>
                        <input type="text" name="nama" class="form-control"
                               placeholder="Contoh: Budi Santoso"
                               value="<?= $editData ? htmlspecialchars($editData['nama']) : '' ?>" required>
                    </div>
                    <!-- NISN -->
                    <div class="col-md-3">
                        <label class="form-label">🔢 NISN</label>
                        <input type="text" name="nisn" class="form-control"
                               placeholder="Contoh: 0061234501"
                               maxlength="10"
                               value="<?= $editData ? htmlspecialchars($editData['nisn']) : '' ?>" required>
                    </div>
                    <!-- Jurusan -->
                    <div class="col-md-3">
                        <label class="form-label">📚 JURUSAN</label>
                        <select name="jurusan" class="form-select" required>
                            <option value="">-- Pilih Jurusan --</option>
                            <?php foreach ($all_jurusan as $j): ?>
                                <option value="<?= htmlspecialchars($j) ?>"
                                    <?= ($editData && $editData['jurusan'] == $j) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($j) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- Tombol -->
                    <div class="col-md-2">
                        <?php if ($editData): ?>
                            <button type="submit" name="update" class="btn-save">✏️ Simpan</button>
                        <?php else: ?>
                            <button type="submit" name="tambah" class="btn-add">➕ Tambah</button>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- TABEL DATA SISWA (data dari tabel `nama_siswa`) -->
    <div class="scard">
        <div class="scard-head">
            <div class="ico-box ico-pink">🎒</div>
            <h5 style="color:#fd79a8;">Daftar Nama Siswa</h5>
            <span class="count-badge">Total: <?= $total_siswa ?> siswa</span>
        </div>
        <div class="scard-body">

            <!-- Search -->
            <div class="row mb-4">
                <div class="col-md-5">
                    <div class="search-wrap">
                        <i class="bi bi-search si"></i>
                        <input type="text" id="searchInput" class="search-input" placeholder="Cari nama atau NISN siswa...">
                    </div>
                </div>
            </div>

            <?php
            $result = mysqli_query($conn, "SELECT * FROM nama_siswa ORDER BY id DESC");
            $jumlah = mysqli_num_rows($result);
            ?>

            <?php if ($jumlah == 0): ?>
                <div class="empty">
                    <div class="e-ico">🎒</div>
                    <p>Belum ada data siswa~ Yuk tambahkan!</p>
                </div>
            <?php else: ?>
                <div style="overflow-x:auto;">
                    <table class="table-cute" id="siswTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Lengkap</th>
                                <th>NISN</th>
                                <th>Jurusan</th>
                                <th>Terdaftar</th>
                                <th style="text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)):

                            // Warna badge jurusan
                            $jur = strtolower($row['jurusan']);
                            if (str_contains($jur, 'komputer') || str_contains($jur, 'tkj') || str_contains($jur, 'jaringan')) {
                                $jclass = 'jur-tkj';
                            } elseif (str_contains($jur, 'perangkat') || str_contains($jur, 'rpl') || str_contains($jur, 'lunak')) {
                                $jclass = 'jur-rpl';
                            } elseif (str_contains($jur, 'multimedia') || str_contains($jur, 'mm')) {
                                $jclass = 'jur-mm';
                            } elseif (str_contains($jur, 'akuntansi')) {
                                $jclass = 'jur-ak';
                            } elseif (str_contains($jur, 'administrasi') || str_contains($jur, 'perkantoran')) {
                                $jclass = 'jur-ap';
                            } elseif (str_contains($jur, 'desain') || str_contains($jur, 'dkv') || str_contains($jur, 'visual')) {
                                $jclass = 'jur-dkv';
                            } elseif (str_contains($jur, 'otomotif')) {
                                $jclass = 'jur-oto';
                            } else {
                                $jclass = 'jur-lain';
                            }
                        ?>
                        <tr>
                            <td><span class="row-num"><?= $no++ ?></span></td>
                            <td>
                                <div style="font-weight:800;color:#2d3436;font-size:0.9rem;">
                                    <?= htmlspecialchars($row['nama']) ?>
                                </div>
                            </td>
                            <td><span class="badge-nisn"><?= htmlspecialchars($row['nisn']) ?></span></td>
                            <td>
                                <span class="badge-jurusan <?= $jclass ?>">
                                    <?= htmlspecialchars($row['jurusan']) ?>
                                </span>
                            </td>
                            <td style="color:#b2bec3;font-size:0.8rem;font-weight:700;">
                                <?= date('d M Y', strtotime($row['created_at'])) ?>
                            </td>
                            <td style="text-align:center;white-space:nowrap;">
                                <a href="dashboard.php?edit=<?= $row['id'] ?>" class="btn-edit me-1">
                                    <i class="bi bi-pencil-fill"></i> Edit
                                </a>
                                <a href="dashboard.php?hapus=<?= $row['id'] ?>"
                                   class="btn-del"
                                   onclick="return confirm('Hapus data <?= htmlspecialchars(addslashes($row['nama'])) ?>?\nAksi ini tidak dapat dibatalkan! 🥺')">
                                    <i class="bi bi-trash-fill"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- FOOTER -->
    <div style="text-align:center;padding:24px 0 32px;color:#b2bec3;font-size:0.8rem;font-weight:700;letter-spacing:0.5px;">
        🌸 Portal Admin Sekolah &nbsp;·&nbsp; Dibuat dengan ❤️ &nbsp;·&nbsp; <?= date('Y') ?>
    </div>

</div>

<script>
// Live search
document.getElementById('searchInput').addEventListener('keyup', function () {
    const val = this.value.toLowerCase();
    const rows = document.querySelectorAll('#siswTable tbody tr');
    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(val) ? '' : 'none';
    });
});
</script>

</body>
</html>
