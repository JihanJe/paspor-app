<?php
require_once 'config.php';

// Ambil data untuk ditampilkan
$query_pendaftar = "SELECT * FROM pendaftar ORDER BY created_at DESC";
$result_pendaftar = mysqli_query($conn, $query_pendaftar);

$query_daftar_ulang = "SELECT du.*, p.nama_pemohon FROM daftar_ulang du 
                       LEFT JOIN pendaftar p ON du.no_daftar = p.no_daftar 
                       ORDER BY du.created_at DESC";
$result_daftar_ulang = mysqli_query($conn, $query_daftar_ulang);

$query_pengurusan = "SELECT pg.*, p.nama_pemohon FROM pengurusan pg 
                     LEFT JOIN pendaftar p ON pg.no_daftar = p.no_daftar 
                     ORDER BY pg.created_at DESC";
$result_pengurusan = mysqli_query($conn, $query_pengurusan);

// Hitung kapasitas hari ini
$today = date('Y-m-d');
$query_capacity = "SELECT COUNT(*) as count FROM pendaftar WHERE tanggal_daftar = '$today'";
$result_capacity = mysqli_query($conn, $query_capacity);
$capacity = mysqli_fetch_assoc($result_capacity)['count'];
$available_slots = max(0, 5 - $capacity);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengajuan Paspor - Kantor Imigrasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        .tab-button.active { 
            background-color: #3b82f6; 
            color: white;
        }
        .stat-card {
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <header class="mb-8">
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white p-6 rounded-xl shadow-lg">
                <h1 class="text-3xl font-bold mb-2">PENGAJUAN PASPOR</h1>
                <h2 class="text-xl mb-4">Kantor Imigrasi Kelas I TPI Jakarta</h2>
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-blue-100">Semester Genap Tahun Akademik 2025/2026</p>
                        <p class="text-blue-100">Mata Kuliah: Pemrograman Web II - Teknik Informatika</p>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold">Programmer: [Jihan Nabiylah]</p>
                        <p class="text-sm text-blue-100">Sistem Informasi Pengajuan Paspor</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Informasi Kapasitas -->
        <div class="mb-6 bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-info-circle text-yellow-400 text-xl"></i>
                </div>
                <div class="ml-3">
                    <p class="text-yellow-700">
                        <span class="font-bold">Kapasitas pendaftaran hari ini (<?php echo date('d/m/Y'); ?>):</span> 
                        <?php echo $capacity; ?> dari 5 kuota. 
                        <span class="font-semibold">Sisa kuota: <?php echo $available_slots; ?> orang.</span>
                        <?php if($capacity >= 5): ?>
                            <span class="text-red-600"> (Pendaftaran hari ini penuh, akan dialihkan ke hari berikutnya)</span>
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Tab Navigation -->
        <div class="mb-8">
            <div class="flex flex-wrap border-b border-gray-200">
                <button class="tab-button active px-6 py-3 font-medium text-gray-700 bg-white border-b-2 border-blue-500" data-tab="pendaftaran">
                    <i class="fas fa-user-plus mr-2"></i> Pendaftaran
                </button>
                <button class="tab-button px-6 py-3 font-medium text-gray-500 hover:text-gray-700" data-tab="daftar-ulang">
                    <i class="fas fa-clipboard-check mr-2"></i> Daftar Ulang
                </button>
                <button class="tab-button px-6 py-3 font-medium text-gray-500 hover:text-gray-700" data-tab="pengurusan">
                    <i class="fas fa-file-alt mr-2"></i> Pengurusan
                </button>
                <button class="tab-button px-6 py-3 font-medium text-gray-500 hover:text-gray-700" data-tab="data">
                    <i class="fas fa-database mr-2"></i> Data Lengkap
                </button>
            </div>
        </div>

        <!-- Tab Content -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <!-- Tab 1: Pendaftaran -->
            <div id="pendaftaran" class="tab-content active">
                <h3 class="text-2xl font-bold text-gray-800 mb-6 pb-3 border-b border-gray-200">
                    <i class="fas fa-user-plus text-blue-500 mr-2"></i>Form Pendaftaran Paspor
                </h3>
                
                <form action="process.php" method="POST" class="space-y-6">
                    <input type="hidden" name="action" value="daftar">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="nama_pemohon">
                                Nama Pemohon <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="nama_pemohon" name="nama_pemohon" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                placeholder="Masukkan nama lengkap">
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="tanggal_daftar">
                                Tanggal Daftar <span class="text-red-500">*</span>
                            </label>
                            <input type="date" id="tanggal_daftar" name="tanggal_daftar" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                value="<?php echo date('Y-m-d'); ?>">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="hari_daftar">
                                Hari Daftar
                            </label>
                            <input type="text" id="hari_daftar" name="hari_daftar" readonly
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50"
                                value="<?php echo getHariIndonesia(date('Y-m-d')); ?>">
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="jam_daftar">
                                Jam Daftar <span class="text-red-500">*</span>
                            </label>
                            <input type="time" id="jam_daftar" name="jam_daftar" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                value="<?php echo date('H:i'); ?>">
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">
                                Nomor Pendaftaran
                            </label>
                            <input type="text" readonly
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 font-mono font-bold text-blue-600"
                                value="<?php echo generateNoDaftar(); ?>">
                            <p class="text-xs text-gray-500 mt-1">*Akan digenerate otomatis</p>
                        </div>
                    </div>
                    
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h4 class="font-bold text-blue-800 mb-2"><i class="fas fa-info-circle mr-2"></i>Informasi Penting:</h4>
                        <ul class="text-sm text-blue-700 list-disc pl-5">
                            <li>Kapasitas pendaftaran 1 hari maksimal 5 orang</li>
                            <li>Jika kuota hari ini penuh, pendaftaran akan dialihkan ke hari berikutnya</li>
                            <li>Pastikan data yang diisi sesuai dengan dokumen asli</li>
                        </ul>
                    </div>
                    
                    <div class="flex justify-end pt-4">
                        <button type="submit" 
                            class="px-8 py-3 bg-gradient-to-r from-blue-500 to-blue-700 text-white font-bold rounded-lg hover:from-blue-600 hover:to-blue-800 focus:ring-4 focus:ring-blue-300 transition flex items-center">
                            <i class="fas fa-save mr-2"></i> Simpan Data Pendaftaran
                        </button>
                    </div>
                </form>
                
                <!-- Data Pendaftar -->
                <div class="mt-10">
                    <h4 class="text-xl font-bold text-gray-800 mb-4">Data Pendaftar Terkini</h4>
                    <div class="overflow-x-auto rounded-lg border border-gray-200">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Daftar</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Pemohon</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Daftar</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hari</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php if(mysqli_num_rows($result_pendaftar) > 0): ?>
                                    <?php while($row = mysqli_fetch_assoc($result_pendaftar)): ?>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap font-mono font-bold text-blue-600"><?php echo $row['no_daftar']; ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap"><?php echo $row['nama_pemohon']; ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap"><?php echo date('d/m/Y', strtotime($row['tanggal_daftar'])); ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap"><?php echo $row['hari_daftar']; ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap"><?php echo date('H:i', strtotime($row['jam_daftar'])); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                            <i class="fas fa-database text-3xl mb-3"></i>
                                            <p class="text-lg">Belum ada data pendaftar</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Tab 2: Daftar Ulang -->
            <div id="daftar-ulang" class="tab-content">
                <h3 class="text-2xl font-bold text-gray-800 mb-6 pb-3 border-b border-gray-200">
                    <i class="fas fa-clipboard-check text-green-500 mr-2"></i>Form Daftar Ulang
                </h3>
                
                <form action="process.php" method="POST" class="space-y-6">
                    <input type="hidden" name="action" value="daftar_ulang">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="no_daftar">
                                Nomor Pendaftaran <span class="text-red-500">*</span>
                            </label>
                            <select id="no_daftar" name="no_daftar" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                                <option value="">Pilih Nomor Pendaftaran</option>
                                <?php
                                $query_pendaftar_options = "SELECT no_daftar, nama_pemohon FROM pendaftar ORDER BY created_at DESC";
                                $result_options = mysqli_query($conn, $query_pendaftar_options);
                                while($row = mysqli_fetch_assoc($result_options)):
                                ?>
                                    <option value="<?php echo $row['no_daftar']; ?>">
                                        <?php echo $row['no_daftar']; ?> - <?php echo $row['nama_pemohon']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">
                                Nomor Antrian
                            </label>
                            <input type="text" readonly
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 font-mono font-bold text-green-600"
                                value="<?php echo generateNoAntrian(); ?>">
                            <p class="text-xs text-gray-500 mt-1">*Akan diberikan jika berkas lengkap</p>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <h4 class="font-bold text-gray-800 mb-4">Kelengkapan Dokumen</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="flex items-center space-x-3 p-3 border border-gray-300 rounded-lg hover:bg-blue-50 cursor-pointer">
                                    <input type="checkbox" name="ktp" value="ada" class="h-5 w-5 text-blue-600 rounded focus:ring-blue-500">
                                    <span class="text-gray-700 font-medium">KTP Asli</span>
                                </label>
                            </div>
                            
                            <div>
                                <label class="flex items-center space-x-3 p-3 border border-gray-300 rounded-lg hover:bg-blue-50 cursor-pointer">
                                    <input type="checkbox" name="kk" value="ada" class="h-5 w-5 text-blue-600 rounded focus:ring-blue-500">
                                    <span class="text-gray-700 font-medium">Kartu Keluarga (KK)</span>
                                </label>
                            </div>
                            
                            <div>
                                <label class="flex items-center space-x-3 p-3 border border-gray-300 rounded-lg hover:bg-blue-50 cursor-pointer">
                                    <input type="checkbox" name="ijazah_akta" value="ada" class="h-5 w-5 text-blue-600 rounded focus:ring-blue-500">
                                    <span class="text-gray-700 font-medium">Ijazah / Akta Lahir</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="tanggal_ulang">
                                Tanggal Daftar Ulang <span class="text-red-500">*</span>
                            </label>
                            <input type="date" id="tanggal_ulang" name="tanggal_ulang" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
                                value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="hari_ulang">
                                Hari Daftar Ulang
                            </label>
                            <input type="text" id="hari_ulang" name="hari_ulang" readonly
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50"
                                value="<?php echo getHariIndonesia(date('Y-m-d')); ?>">
                        </div>
                    </div>
                    
                    <div class="bg-green-50 p-4 rounded-lg">
                        <h4 class="font-bold text-green-800 mb-2"><i class="fas fa-check-circle mr-2"></i>Ketentuan:</h4>
                        <ul class="text-sm text-green-700 list-disc pl-5">
                            <li>Jika KTP, KK, dan Ijazah/Akta semua ADA maka Keterangan = OK</li>
                            <li>Jika Keterangan OK maka akan mendapatkan nomor antrian otomatis</li>
                            <li>Pastikan dokumen sesuai dengan asli dan masih berlaku</li>
                        </ul>
                    </div>
                    
                    <div class="flex justify-end pt-4">
                        <button type="submit" 
                            class="px-8 py-3 bg-gradient-to-r from-green-500 to-green-700 text-white font-bold rounded-lg hover:from-green-600 hover:to-green-800 focus:ring-4 focus:ring-green-300 transition flex items-center">
                            <i class="fas fa-clipboard-check mr-2"></i> Proses Daftar Ulang
                        </button>
                    </div>
                </form>
                
                <!-- Data Daftar Ulang -->
                <div class="mt-10">
                    <h4 class="text-xl font-bold text-gray-800 mb-4">Data Daftar Ulang</h4>
                    <div class="overflow-x-auto rounded-lg border border-gray-200">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Antrian</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Daftar</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Pemohon</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">KTP</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">KK</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ijazah/Akta</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php if(mysqli_num_rows($result_daftar_ulang) > 0): ?>
                                    <?php while($row = mysqli_fetch_assoc($result_daftar_ulang)): ?>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap font-mono font-bold <?php echo $row['keterangan'] == 'OK' ? 'text-green-600' : 'text-gray-500'; ?>">
                                                <?php echo $row['no_antrian'] ?: '-'; ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap"><?php echo $row['no_daftar']; ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap"><?php echo $row['nama_pemohon']; ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-3 py-1 text-xs rounded-full <?php echo $row['ktp'] == 'ada' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                                    <?php echo $row['ktp']; ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-3 py-1 text-xs rounded-full <?php echo $row['kk'] == 'ada' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                                    <?php echo $row['kk']; ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-3 py-1 text-xs rounded-full <?php echo $row['ijazah_akta'] == 'ada' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                                    <?php echo $row['ijazah_akta']; ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-3 py-1 text-xs rounded-full <?php echo $row['keterangan'] == 'OK' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                                    <?php echo $row['keterangan']; ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                            <i class="fas fa-clipboard-list text-3xl mb-3"></i>
                                            <p class="text-lg">Belum ada data daftar ulang</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Tab 3: Pengurusan -->
            <div id="pengurusan" class="tab-content">
                <h3 class="text-2xl font-bold text-gray-800 mb-6 pb-3 border-b border-gray-200">
                    <i class="fas fa-file-alt text-purple-500 mr-2"></i>Form Pengurusan Paspor
                </h3>
                
                <form action="process.php" method="POST" class="space-y-6">
                    <input type="hidden" name="action" value="pengurusan">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="no_daftar_pengurusan">
                                Nomor Daftar / Antrian <span class="text-red-500">*</span>
                            </label>
                            <select id="no_daftar_pengurusan" name="no_daftar" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition">
                                <option value="">Pilih Nomor Daftar</option>
                                <?php
                                $query_daftar_ulang_options = "SELECT du.no_daftar, du.no_antrian, p.nama_pemohon 
                                                              FROM daftar_ulang du 
                                                              LEFT JOIN pendaftar p ON du.no_daftar = p.no_daftar 
                                                              WHERE du.keterangan = 'OK' 
                                                              ORDER BY du.created_at DESC";
                                $result_du_options = mysqli_query($conn, $query_daftar_ulang_options);
                                while($row = mysqli_fetch_assoc($result_du_options)):
                                ?>
                                    <option value="<?php echo $row['no_daftar']; ?>">
                                        <?php echo $row['no_daftar']; ?> (Antrian: <?php echo $row['no_antrian']; ?>) - <?php echo $row['nama_pemohon']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">
                                Biaya Pengurusan
                            </label>
                            <div class="flex items-center">
                                <span class="text-2xl font-bold text-purple-600">Rp 355.000</span>
                                <span class="ml-3 px-3 py-1 bg-purple-100 text-purple-800 text-sm font-semibold rounded-full">Tetap</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-purple-50 p-4 rounded-lg">
                        <h4 class="font-bold text-purple-800 mb-2"><i class="fas fa-list-check mr-2"></i>Verifikasi Berkas:</h4>
                        <ul class="text-sm text-purple-700 list-disc pl-5">
                            <li>Jika KTP, KK, dan Ijazah/Akte semua ADA maka status berkas = LENGKAP</li>
                            <li>Jika berkas LENGKAP maka status = DITERIMA dan keterangan = OK</li>
                            <li>Biaya pengurusan paspor: Rp 355.000</li>
                        </ul>
                    </div>
                    
                    <div class="flex justify-end pt-4">
                        <button type="submit" 
                            class="px-8 py-3 bg-gradient-to-r from-purple-500 to-purple-700 text-white font-bold rounded-lg hover:from-purple-600 hover:to-purple-800 focus:ring-4 focus:ring-purple-300 transition flex items-center">
                            <i class="fas fa-file-alt mr-2"></i> Proses Pengurusan
                        </button>
                    </div>
                </form>
                
                <!-- Data Pengurusan -->
                <div class="mt-10">
                    <h4 class="text-xl font-bold text-gray-800 mb-4">Data Pengurusan Paspor</h4>
                    <div class="overflow-x-auto rounded-lg border border-gray-200">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Antrian</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Daftar</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Pemohon</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Berkas</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keterangan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pembayaran</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php if(mysqli_num_rows($result_pengurusan) > 0): ?>
                                    <?php while($row = mysqli_fetch_assoc($result_pengurusan)): ?>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap font-mono font-bold text-purple-600"><?php echo $row['no_antrian']; ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap"><?php echo $row['no_daftar']; ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap"><?php echo $row['nama_pemohon']; ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-3 py-1 text-xs rounded-full <?php echo $row['berkas'] == 'lengkap' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'; ?>">
                                                    <?php echo $row['berkas']; ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-3 py-1 text-xs rounded-full <?php 
                                                    if($row['status'] == 'diterima') echo 'bg-green-100 text-green-800';
                                                    elseif($row['status'] == 'ditolak') echo 'bg-red-100 text-red-800';
                                                    else echo 'bg-yellow-100 text-yellow-800';
                                                ?>">
                                                    <?php echo $row['status']; ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-3 py-1 text-xs rounded-full <?php echo $row['keterangan'] == 'OK' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                                    <?php echo $row['keterangan']; ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap font-bold">
                                                Rp <?php echo number_format($row['pembayaran'], 0, ',', '.'); ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                            <i class="fas fa-file-alt text-3xl mb-3"></i>
                                            <p class="text-lg">Belum ada data pengurusan</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Tab 4: Data Lengkap -->
            <div id="data" class="tab-content">
                <h3 class="text-2xl font-bold text-gray-800 mb-6 pb-3 border-b border-gray-200">
                    <i class="fas fa-database text-orange-500 mr-2"></i>Data Lengkap Pengajuan Paspor
                </h3>
                
                <!-- Statistik -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="stat-card bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-xl shadow-lg">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-sm opacity-90">Total Pendaftar</p>
                                <p class="text-3xl font-bold mt-2">
                                    <?php 
                                    $query_total = "SELECT COUNT(*) as total FROM pendaftar";
                                    $result_total = mysqli_query($conn, $query_total);
                                    echo mysqli_fetch_assoc($result_total)['total'];
                                    ?>
                                </p>
                            </div>
                            <i class="fas fa-users text-3xl opacity-80"></i>
                        </div>
                    </div>
                    
                    <div class="stat-card bg-gradient-to-r from-green-500 to-green-600 text-white p-6 rounded-xl shadow-lg">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-sm opacity-90">Daftar Ulang OK</p>
                                <p class="text-3xl font-bold mt-2">
                                    <?php 
                                    $query_ok = "SELECT COUNT(*) as total FROM daftar_ulang WHERE keterangan = 'OK'";
                                    $result_ok = mysqli_query($conn, $query_ok);
                                    echo mysqli_fetch_assoc($result_ok)['total'];
                                    ?>
                                </p>
                            </div>
                            <i class="fas fa-clipboard-check text-3xl opacity-80"></i>
                        </div>
                    </div>
                    
                    <div class="stat-card bg-gradient-to-r from-purple-500 to-purple-600 text-white p-6 rounded-xl shadow-lg">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-sm opacity-90">Pengurusan Diterima</p>
                                <p class="text-3xl font-bold mt-2">
                                    <?php 
                                    $query_diterima = "SELECT COUNT(*) as total FROM pengurusan WHERE status = 'diterima'";
                                    $result_diterima = mysqli_query($conn, $query_diterima);
                                    echo mysqli_fetch_assoc($result_diterima)['total'];
                                    ?>
                                </p>
                            </div>
                            <i class="fas fa-file-circle-check text-3xl opacity-80"></i>
                        </div>
                    </div>
                    
                    <div class="stat-card bg-gradient-to-r from-orange-500 to-orange-600 text-white p-6 rounded-xl shadow-lg">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-sm opacity-90">Total Penerimaan</p>
                                <p class="text-3xl font-bold mt-2">
                                    Rp <?php 
                                    $query_penerimaan = "SELECT SUM(pembayaran) as total FROM pengurusan";
                                    $result_penerimaan = mysqli_query($conn, $query_penerimaan);
                                    $total = mysqli_fetch_assoc($result_penerimaan)['total'] ?: 0;
                                    echo number_format($total, 0, ',', '.');
                                    ?>
                                </p>
                            </div>
                            <i class="fas fa-money-bill-wave text-3xl opacity-80"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Tabel Data Lengkap -->
                <div class="overflow-x-auto rounded-lg border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No.</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Daftar</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Pemohon</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Daftar Ulang</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Berkas</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php
                            $query_all = "SELECT p.no_daftar, p.nama_pemohon, 
                                         du.keterangan as du_keterangan, du.no_antrian,
                                         pg.berkas, pg.status, pg.pembayaran
                                         FROM pendaftar p
                                         LEFT JOIN daftar_ulang du ON p.no_daftar = du.no_daftar
                                         LEFT JOIN pengurusan pg ON p.no_daftar = pg.no_daftar
                                         ORDER BY p.created_at DESC";
                            $result_all = mysqli_query($conn, $query_all);
                            $no = 1;
                            ?>
                            <?php if(mysqli_num_rows($result_all) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($result_all)): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo $no++; ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap font-mono font-bold text-blue-600"><?php echo $row['no_daftar']; ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap"><?php echo $row['nama_pemohon']; ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php if($row['du_keterangan']): ?>
                                                <span class="px-3 py-1 text-xs rounded-full <?php echo $row['du_keterangan'] == 'OK' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                                    <?php echo $row['du_keterangan']; ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-gray-400">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php if($row['berkas']): ?>
                                                <span class="px-3 py-1 text-xs rounded-full <?php echo $row['berkas'] == 'lengkap' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'; ?>">
                                                    <?php echo $row['berkas']; ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-gray-400">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php if($row['status']): ?>
                                                <span class="px-3 py-1 text-xs rounded-full <?php 
                                                    if($row['status'] == 'diterima') echo 'bg-green-100 text-green-800';
                                                    elseif($row['status'] == 'ditolak') echo 'bg-red-100 text-red-800';
                                                    else echo 'bg-yellow-100 text-yellow-800';
                                                ?>">
                                                    <?php echo $row['status']; ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-gray-400">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap font-bold">
                                            <?php if($row['pembayaran'] > 0): ?>
                                                Rp <?php echo number_format($row['pembayaran'], 0, ',', '.'); ?>
                                            <?php else: ?>
                                                <span class="text-gray-400">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                        <i class="fas fa-database text-3xl mb-3"></i>
                                        <p class="text-lg">Belum ada data</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <footer class="mt-12 pt-8 border-t border-gray-200 text-center text-gray-600">
            <p class="mb-2">Sistem Pengajuan Paspor - Kantor Imigrasi Kelas I TPI Cilacap</p>
            <p class="text-sm">© 2025/2026 - Mata Kuliah Pemrograman Web II - Teknik Informatika</p>
            <p class="text-sm mt-2">Dibuat oleh: [Nama Mahasiswa] - Semester Genap</p>
        </footer>
    </div>

    <script>
        // Tab functionality
        document.querySelectorAll('.tab-button').forEach(button => {
            button.addEventListener('click', () => {
                // Remove active class from all buttons and content
                document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
                
                // Add active class to clicked button
                button.classList.add('active');
                
                // Show corresponding content
                const tabId = button.getAttribute('data-tab');
                document.getElementById(tabId).classList.add('active');
            });
        });
        
        // Auto-update hari when tanggal changes
        document.getElementById('tanggal_daftar').addEventListener('change', function() {
            const date = new Date(this.value);
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            document.getElementById('hari_daftar').value = days[date.getDay()];
        });
        
        document.getElementById('tanggal_ulang').addEventListener('change', function() {
            const date = new Date(this.value);
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            document.getElementById('hari_ulang').value = days[date.getDay()];
        });
        
        // Form validation and feedback
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const requiredFields = this.querySelectorAll('[required]');
                let valid = true;
                
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        valid = false;
                        field.classList.add('border-red-500');
                    } else {
                        field.classList.remove('border-red-500');
                    }
                });
                
                if (!valid) {
                    e.preventDefault();
                    alert('Harap isi semua field yang wajib diisi!');
                }
            });
        });
        
        // Show success message if exists in URL
        if (window.location.search.includes('success=1')) {
            alert('Data berhasil disimpan!');
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    </script>
</body>
</html>