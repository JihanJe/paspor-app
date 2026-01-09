<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'daftar') {
        // Proses Pendaftaran
        $nama_pemohon = mysqli_real_escape_string($conn, $_POST['nama_pemohon']);
        $tanggal_daftar = mysqli_real_escape_string($conn, $_POST['tanggal_daftar']);
        $hari_daftar = getHariIndonesia($tanggal_daftar);
        $jam_daftar = mysqli_real_escape_string($conn, $_POST['jam_daftar']);
        
        // Cek kapasitas hari ini
        $query_capacity = "SELECT COUNT(*) as count FROM pendaftar WHERE tanggal_daftar = '$tanggal_daftar'";
        $result_capacity = mysqli_query($conn, $query_capacity);
        $capacity = mysqli_fetch_assoc($result_capacity)['count'];
        
        // Jika kapasitas penuh, pindah ke hari berikutnya
        if ($capacity >= 5) {
            $tanggal_daftar = date('Y-m-d', strtotime($tanggal_daftar . ' +1 day'));
            $hari_daftar = getHariIndonesia($tanggal_daftar);
        }
        
        // Generate nomor daftar
        $no_daftar = generateNoDaftar();
        
        // Insert ke database
        $query = "INSERT INTO pendaftar (no_daftar, nama_pemohon, tanggal_daftar, hari_daftar, jam_daftar) 
                  VALUES ('$no_daftar', '$nama_pemohon', '$tanggal_daftar', '$hari_daftar', '$jam_daftar')";
        
        if (mysqli_query($conn, $query)) {
            header('Location: index.php?success=1');
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
        
    } elseif ($action === 'daftar_ulang') {
        // Proses Daftar Ulang
        $no_daftar = mysqli_real_escape_string($conn, $_POST['no_daftar']);
        $ktp = isset($_POST['ktp']) ? 'ada' : 'tidak';
        $kk = isset($_POST['kk']) ? 'ada' : 'tidak';
        $ijazah_akta = isset($_POST['ijazah_akta']) ? 'ada' : 'tidak';
        $tanggal_ulang = mysqli_real_escape_string($conn, $_POST['tanggal_ulang']);
        $hari_ulang = getHariIndonesia($tanggal_ulang);
        
        // Tentukan keterangan
        if ($ktp === 'ada' && $kk === 'ada' && $ijazah_akta === 'ada') {
            $keterangan = 'OK';
            $no_antrian = generateNoAntrian();
        } else {
            $keterangan = 'tidak';
            $no_antrian = '';
        }
        
        // Insert ke database
        $query = "INSERT INTO daftar_ulang (no_daftar, ktp, kk, ijazah_akta, hari_ulang, tanggal_ulang, keterangan, no_antrian) 
                  VALUES ('$no_daftar', '$ktp', '$kk', '$ijazah_akta', '$hari_ulang', '$tanggal_ulang', '$keterangan', '$no_antrian')";
        
        if (mysqli_query($conn, $query)) {
            header('Location: index.php?success=1');
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
        
    } elseif ($action === 'pengurusan') {
        // Proses Pengurusan
        $no_daftar = mysqli_real_escape_string($conn, $_POST['no_daftar']);
        
        // Ambil data daftar ulang untuk cek berkas
        $query_check = "SELECT * FROM daftar_ulang WHERE no_daftar = '$no_daftar'";
        $result_check = mysqli_query($conn, $query_check);
        
        if (mysqli_num_rows($result_check) > 0) {
            $row = mysqli_fetch_assoc($result_check);
            
            // Tentukan kelengkapan berkas
            if ($row['ktp'] === 'ada' && $row['kk'] === 'ada' && $row['ijazah_akta'] === 'ada') {
                $berkas = 'lengkap';
                $status = 'diterima';
                $keterangan = 'OK';
                $pembayaran = 355000;
            } else {
                $berkas = 'tidak lengkap';
                $status = 'ditolak';
                $keterangan = 'tidak';
                $pembayaran = 0;
            }
            
            // Ambil data pendaftar
            $query_pendaftar = "SELECT nama_pemohon FROM pendaftar WHERE no_daftar = '$no_daftar'";
            $result_pendaftar = mysqli_query($conn, $query_pendaftar);
            $pendaftar = mysqli_fetch_assoc($result_pendaftar);
            $nama_pemohon = $pendaftar['nama_pemohon'];
            
            // Insert ke database
            $query = "INSERT INTO pengurusan (no_daftar, no_antrian, nama_pemohon, berkas, status, keterangan, pembayaran) 
                      VALUES ('$no_daftar', '{$row['no_antrian']}', '$nama_pemohon', '$berkas', '$status', '$keterangan', $pembayaran)";
            
            if (mysqli_query($conn, $query)) {
                header('Location: index.php?success=1');
                exit();
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        } else {
            echo "Data daftar ulang tidak ditemukan!";
        }
    }
}
?>