<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Peminjaman Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4"><i class="bi bi-person-badge"></i> Status Peminjaman Anggota</h1>
        
        <?php
        // 1. Data Anggota (Sesuai Spesifikasi)
        $nama_anggota = "Budi Santoso";
        $total_pinjaman = 2;
        $buku_terlambat = 1;
        $hari_keterlambatan = 5; // hari

        // Aturan Tambahan (Konstanta)
        $maksimal_pinjam = 3;
        $denda_per_hari = 1000;
        $maksimal_denda = 50000;

        // 2 & 3. Business Logic dengan IF-ELSEIF-ELSE
        
        // A. Hitung Denda
        $total_denda = 0;
        if ($buku_terlambat > 0 && $hari_keterlambatan > 0) {
            $total_denda = $buku_terlambat * $hari_keterlambatan * $denda_per_hari;
            
            // Cek apakah denda melebihi batas maksimal
            if ($total_denda > $maksimal_denda) {
                $total_denda = $maksimal_denda;
            }
        }

        // B. Cek Status Izin Pinjam Baru
        $bisa_pinjam = false;
        $pesan_status = "";
        $warna_alert = "";

        if ($buku_terlambat > 0) {
            $bisa_pinjam = false;
            $pesan_status = "Tidak dapat meminjam buku. Anda memiliki buku yang terlambat dikembalikan.";
            $warna_alert = "danger";
        } elseif ($total_pinjaman >= $maksimal_pinjam) {
            $bisa_pinjam = false;
            $pesan_status = "Tidak dapat meminjam buku. Kuota peminjaman Anda sudah penuh (Maksimal $maksimal_pinjam buku).";
            $warna_alert = "warning";
        } else {
            $sisa_kuota = $maksimal_pinjam - $total_pinjaman;
            $bisa_pinjam = true;
            $pesan_status = "Anda dapat meminjam buku. Sisa kuota pinjaman Anda: $sisa_kuota buku.";
            $warna_alert = "success";
        }

        // 3. Business Logic dengan SWITCH (Menentukan Level Member)
        // Menggunakan switch(true) untuk mengevaluasi rentang nilai (range)
        $level_member = "";
        $badge_warna = "";
        $icon_level = "";

        switch (true) {
            case ($total_pinjaman >= 0 && $total_pinjaman <= 5):
                $level_member = "Bronze";
                $badge_warna = "bg-secondary"; // Coklat/Abu-abu
                $icon_level = "award";
                break;
            case ($total_pinjaman >= 6 && $total_pinjaman <= 15):
                $level_member = "Silver";
                $badge_warna = "bg-secondary bg-gradient border border-light"; // Efek perak
                $icon_level = "award-fill";
                break;
            case ($total_pinjaman > 15):
                $level_member = "Gold";
                $badge_warna = "bg-warning text-dark"; // Emas
                $icon_level = "trophy-fill";
                break;
            default:
                $level_member = "Unranked";
                $badge_warna = "bg-dark";
                $icon_level = "question-circle";
        }
        ?>

        <div class="row">
            <div class="col-md-5 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-person-circle"></i> Profil Anggota</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <th width="150">Nama Anggota</th>
                                <td>: <strong><?php echo $nama_anggota; ?></strong></td>
                            </tr>
                            <tr>
                                <th>Level Member</th>
                                <td>: 
                                    <span class="badge <?php echo $badge_warna; ?> p-2 fs-6">
                                        <i class="bi bi-<?php echo $icon_level; ?>"></i> <?php echo $level_member; ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Buku Dipinjam</th>
                                <td>: <?php echo $total_pinjaman; ?> buku</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-7 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="bi bi-info-circle"></i> Status Saat Ini</h5>
                    </div>
                    <div class="card-body">
                        
                        <div class="alert alert-<?php echo $warna_alert; ?> d-flex align-items-center" role="alert">
                            <i class="bi <?php echo $bisa_pinjam ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill'; ?> flex-shrink-0 me-3 fs-3"></i>
                            <div>
                                <h5 class="alert-heading mb-1"><?php echo $bisa_pinjam ? "Status: Diizinkan" : "Status: Ditangguhkan"; ?></h5>
                                <?php echo $pesan_status; ?>
                            </div>
                        </div>

                        <?php if ($buku_terlambat > 0): ?>
                            <div class="card border-danger mt-3">
                                <div class="card-body text-danger">
                                    <h6 class="card-title fw-bold">
                                        <i class="bi bi-bell-fill"></i> Peringatan Keterlambatan!
                                    </h6>
                                    <hr class="mt-1 mb-2">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <ul class="list-unstyled mb-0">
                                                <li>Buku Terlambat: <strong><?php echo $buku_terlambat; ?> buku</strong></li>
                                                <li>Lama Terlambat: <strong><?php echo $hari_keterlambatan; ?> hari</strong></li>
                                            </ul>
                                        </div>
                                        <div class="col-sm-6 text-end">
                                            <p class="mb-0 text-muted"><small>Tarif: Rp 1.000/hari/buku</small></p>
                                            <h5 class="mb-0 mt-1">Total Denda: <span class="badge bg-danger">Rp <?php echo number_format($total_denda, 0, ',', '.'); ?></span></h5>
                                            <?php if ($total_denda == $maksimal_denda): ?>
                                                <small class="text-danger"><em>*Sudah mencapai batas maksimal denda</em></small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
        
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>