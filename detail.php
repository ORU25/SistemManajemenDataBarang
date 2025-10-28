<?php
require_once 'config.php';
require_once 'functions.php';

$page_title = 'Detail Barang';
$current_page = 'detail';

// Ambil ID dari parameter
$id = get_param('id');

// Validasi ID
if (empty($id) || !is_numeric($id)) {
    set_flash('message', 'ID barang tidak valid', 'error');
    redirect('index.php');
}

// Ambil data barang
$pdo = getConnection();
$query = "SELECT * FROM barang WHERE id = :id";
$stmt = $pdo->prepare($query);
$stmt->execute([':id' => $id]);
$barang = $stmt->fetch();

// Cek apakah data ditemukan
if (!$barang) {
    set_flash('message', 'Data barang tidak ditemukan', 'error');
    redirect('index.php');
}

include 'includes/header.php';
?>

<!-- Header Section -->
<div class="mb-6">
    <div class="flex items-center mb-2">
        <a href="index.php" class="text-blue-600 hover:text-blue-800 mr-3">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-eye text-blue-600 mr-2"></i>Detail Barang
        </h1>
    </div>
    <p class="text-gray-600 ml-8">Informasi lengkap tentang barang</p>
</div>

<!-- Detail Card -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <!-- Header Card -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-white"><?php echo htmlspecialchars($barang['nama_barang']); ?></h2>
                <p class="text-blue-100 mt-1">
                    <i class="fas fa-barcode mr-2"></i><?php echo htmlspecialchars($barang['kode_barang']); ?>
                </p>
            </div>
            <div class="text-right">
                <span class="inline-block bg-white text-blue-600 px-4 py-2 rounded-full text-sm font-semibold">
                    <i class="fas fa-tag mr-1"></i><?php echo htmlspecialchars($barang['kategori']); ?>
                </span>
            </div>
        </div>
    </div>
    
    <!-- Body Card -->
    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Harga -->
            <div class="bg-green-50 rounded-lg p-4 border border-green-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-green-600 font-medium mb-1">Harga Satuan</p>
                        <p class="text-3xl font-bold text-green-700"><?php echo format_rupiah($barang['harga']); ?></p>
                    </div>
                    <div class="bg-green-200 rounded-full w-16 h-16 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-money-bill-wave text-green-700 text-2xl"></i>
                    </div>
                </div>
            </div>
            
            <!-- Stok -->
            <div class="bg-<?php echo $barang['stok'] < 10 ? 'red' : 'blue'; ?>-50 rounded-lg p-4 border border-<?php echo $barang['stok'] < 10 ? 'red' : 'blue'; ?>-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-<?php echo $barang['stok'] < 10 ? 'red' : 'blue'; ?>-600 font-medium mb-1">Stok Tersedia</p>
                        <p class="text-3xl font-bold text-<?php echo $barang['stok'] < 10 ? 'red' : 'blue'; ?>-700">
                            <?php echo $barang['stok']; ?> <span class="text-lg">Unit</span>
                        </p>
                        <?php if ($barang['stok'] < 10): ?>
                            <p class="text-xs text-red-600 mt-1">
                                <i class="fas fa-exclamation-triangle mr-1"></i>Stok Menipis
                            </p>
                        <?php endif; ?>
                    </div>
                    <div class="bg-<?php echo $barang['stok'] < 10 ? 'red' : 'blue'; ?>-200 rounded-full w-16 h-16 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-boxes text-<?php echo $barang['stok'] < 10 ? 'red' : 'blue'; ?>-700 text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Deskripsi -->
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                <i class="fas fa-align-left text-gray-600 mr-2"></i>Deskripsi
            </h3>
            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                <?php if (!empty($barang['deskripsi'])): ?>
                    <p class="text-gray-700 leading-relaxed"><?php echo nl2br(htmlspecialchars($barang['deskripsi'])); ?></p>
                <?php else: ?>
                    <p class="text-gray-400 italic">Tidak ada deskripsi</p>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Informasi Waktu -->
        <div class="border-t pt-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                <i class="fas fa-info-circle text-gray-600 mr-2"></i>Informasi Tambahan
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex items-start">
                    <div class="bg-blue-100 rounded-full w-12 h-12 flex items-center justify-center flex-shrink-0 mr-3">
                        <i class="fas fa-calendar-plus text-blue-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 font-medium">Dibuat Pada</p>
                        <p class="text-gray-900"><?php echo format_tanggal($barang['created_at']); ?></p>
                    </div>
                </div>
                <div class="flex items-start">
                    <div class="bg-yellow-100 rounded-full w-12 h-12 flex items-center justify-center flex-shrink-0 mr-3">
                        <i class="fas fa-calendar text-yellow-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 font-medium">Terakhir Diubah</p>
                        <p class="text-gray-900"><?php echo format_tanggal($barang['updated_at']); ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Total Nilai Stok -->
        <div class="mt-6 bg-gradient-to-r from-purple-50 to-pink-50 rounded-lg p-4 border border-purple-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-purple-600 font-medium mb-1">Total Nilai Stok</p>
                    <p class="text-2xl font-bold text-purple-700">
                        <?php echo format_rupiah($barang['harga'] * $barang['stok']); ?>
                    </p>
                    <p class="text-xs text-purple-600 mt-1">
                        Harga × Stok = <?php echo format_rupiah($barang['harga']); ?> × <?php echo $barang['stok']; ?>
                    </p>
                </div>
                <div class="bg-purple-200 rounded-full w-16 h-16 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-calculator text-purple-700 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer Card - Action Buttons -->
    <div class="bg-gray-50 px-6 py-4 border-t flex justify-between items-center">
        <a href="index.php" class="text-gray-700 bg-white border border-gray-300 hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 font-medium rounded-lg text-sm px-5 py-2.5 inline-flex items-center">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar
        </a>
        <div class="flex space-x-3">
            <a href="edit.php?id=<?php echo $barang['id']; ?>" class="text-white bg-yellow-500 hover:bg-yellow-600 focus:ring-4 focus:outline-none focus:ring-yellow-300 font-medium rounded-lg text-sm px-5 py-2.5 inline-flex items-center">
                <i class="fas fa-edit mr-2"></i>Edit Barang
            </a>
            <button type="button" onclick="confirmDelete(<?php echo $barang['id']; ?>, '<?php echo htmlspecialchars($barang['nama_barang'], ENT_QUOTES); ?>')" class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 inline-flex items-center">
                <i class="fas fa-trash mr-2"></i>Hapus Barang
            </button>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div id="popup-modal" tabindex="-1" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-md max-h-full">
        <div class="relative bg-white rounded-lg shadow">
            <button type="button" class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-hide="popup-modal">
                <i class="fas fa-times w-3 h-3"></i>
                <span class="sr-only">Close modal</span>
            </button>
            <div class="p-4 md:p-5 text-center">
                <i class="fas fa-exclamation-triangle mx-auto mb-4 text-gray-400 w-12 h-12 text-5xl"></i>
                <h3 class="mb-5 text-lg font-normal text-gray-500">
                    Apakah Anda yakin ingin menghapus barang <strong id="item-name"></strong>?
                </h3>
                <form id="delete-form" method="POST" action="hapus.php" class="inline-flex">
                    <input type="hidden" name="id" id="delete-id">
                    <button type="submit" class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center mr-2">
                        <i class="fas fa-trash mr-2"></i>Ya, Hapus
                    </button>
                    <button data-modal-hide="popup-modal" type="button" class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10">
                        Batal
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(id, name) {
    document.getElementById('delete-id').value = id;
    document.getElementById('item-name').textContent = name;
    
    const modal = document.getElementById('popup-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

document.getElementById('popup-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        this.classList.add('hidden');
        this.classList.remove('flex');
    }
});

document.querySelectorAll('[data-modal-hide="popup-modal"]').forEach(button => {
    button.addEventListener('click', function() {
        document.getElementById('popup-modal').classList.add('hidden');
        document.getElementById('popup-modal').classList.remove('flex');
    });
});
</script>

<?php include 'includes/footer.php'; ?>
