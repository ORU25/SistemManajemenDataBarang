<?php
require_once 'config.php';
require_once 'functions.php';

$page_title = 'Edit Barang';
$current_page = 'edit';

// Ambil ID dari parameter
$id = get_param('id');

// Validasi ID
if (empty($id) || !is_numeric($id)) {
    set_flash('message', 'ID barang tidak valid', 'error');
    redirect('index.php');
}

// Variabel untuk menyimpan data dan error
$errors = [];
$data = [];

// Ambil koneksi database
$pdo = getConnection();

// Jika form disubmit
if (is_post()) {
    // Ambil dan sanitasi input
    $data['id'] = post('id');
    $data['kode_barang'] = post('kode_barang');
    $data['nama_barang'] = post('nama_barang');
    $data['kategori'] = post('kategori');
    $data['harga'] = post('harga');
    $data['stok'] = post('stok');
    $data['deskripsi'] = post('deskripsi');
    
    // Validasi ID sama
    if ($data['id'] != $id) {
        set_flash('message', 'Data tidak valid', 'error');
        redirect('index.php');
    }
    
    // Validasi Kode Barang
    if (!validate_required($data['kode_barang'])) {
        $errors['kode_barang'] = 'Kode barang harus diisi';
    } elseif (!validate_length($data['kode_barang'], 3, 50)) {
        $errors['kode_barang'] = 'Kode barang harus antara 3-50 karakter';
    } elseif (!validate_kode_barang($data['kode_barang'])) {
        $errors['kode_barang'] = 'Kode barang hanya boleh huruf kapital dan angka';
    }
    
    // Validasi Nama Barang
    if (!validate_required($data['nama_barang'])) {
        $errors['nama_barang'] = 'Nama barang harus diisi';
    } elseif (!validate_length($data['nama_barang'], 3, 255)) {
        $errors['nama_barang'] = 'Nama barang harus antara 3-255 karakter';
    }
    
    // Validasi Kategori
    if (!validate_required($data['kategori'])) {
        $errors['kategori'] = 'Kategori harus diisi';
    } elseif (!validate_length($data['kategori'], 3, 100)) {
        $errors['kategori'] = 'Kategori harus antara 3-100 karakter';
    }
    
    // Validasi Harga
    if (!validate_required($data['harga'])) {
        $errors['harga'] = 'Harga harus diisi';
    } elseif (!validate_price($data['harga'])) {
        $errors['harga'] = 'Harga harus berupa angka positif';
    }
    
    // Validasi Stok
    if (!validate_required($data['stok'])) {
        $errors['stok'] = 'Stok harus diisi';
    } elseif (!validate_numeric($data['stok'])) {
        $errors['stok'] = 'Stok harus berupa angka positif';
    }
    
    // Validasi Deskripsi (optional)
    if (!empty($data['deskripsi']) && !validate_length($data['deskripsi'], 0, 1000)) {
        $errors['deskripsi'] = 'Deskripsi maksimal 1000 karakter';
    }
    
    // Jika tidak ada error, cek duplikasi dan update database
    if (empty($errors)) {
        // Cek apakah kode barang sudah digunakan oleh barang lain
        $check_query = "SELECT id FROM barang WHERE kode_barang = :kode_barang AND id != :id";
        $stmt = $pdo->prepare($check_query);
        $stmt->execute([':kode_barang' => $data['kode_barang'], ':id' => $id]);
        
        if ($stmt->fetch()) {
            $errors['kode_barang'] = 'Kode barang sudah digunakan';
        } else {
            // Update data
            $update_query = "UPDATE barang SET kode_barang = :kode_barang, nama_barang = :nama_barang, 
                           kategori = :kategori, harga = :harga, stok = :stok, deskripsi = :deskripsi 
                           WHERE id = :id";
            $stmt = $pdo->prepare($update_query);
            
            try {
                $stmt->execute([
                    ':kode_barang' => $data['kode_barang'],
                    ':nama_barang' => $data['nama_barang'],
                    ':kategori' => $data['kategori'],
                    ':harga' => $data['harga'],
                    ':stok' => $data['stok'],
                    ':deskripsi' => $data['deskripsi'],
                    ':id' => $id
                ]);
                
                if ($stmt->rowCount() > 0) {
                    set_flash('message', 'Data barang berhasil diperbarui', 'success');
                } else {
                    set_flash('message', 'Tidak ada perubahan data', 'success');
                }
                redirect('detail.php?id=' . $id);
            } catch (PDOException $e) {
                $errors['general'] = 'Terjadi kesalahan saat memperbarui data. Silakan coba lagi.';
            }
        }
    }
} else {
    // Load data untuk prefill form
    $query = "SELECT * FROM barang WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute([':id' => $id]);
    $data = $stmt->fetch();
    
    if (!$data) {
        set_flash('message', 'Data barang tidak ditemukan', 'error');
        redirect('index.php');
    }
}

include 'includes/header.php';
?>

<!-- Header Section -->
<div class="mb-6">
    <div class="flex items-center mb-2">
        <a href="detail.php?id=<?php echo $id; ?>" class="text-blue-600 hover:text-blue-800 mr-3">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-edit text-yellow-600 mr-2"></i>Edit Barang
        </h1>
    </div>
    <p class="text-gray-600 ml-8">Perbarui informasi barang</p>
</div>

<!-- Error General -->
<?php if (isset($errors['general'])): ?>
<div class="flex items-center p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50" role="alert">
    <i class="fas fa-exclamation-circle flex-shrink-0 w-5 h-5 mr-3"></i>
    <span class="sr-only">Error</span>
    <div>
        <span class="font-medium">Gagal memperbarui data!</span> <?php echo $errors['general']; ?>
    </div>
</div>
<?php endif; ?>

<!-- Form -->
<div class="bg-white rounded-lg shadow-md p-6">
    <form method="POST" action="" class="space-y-6">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($data['id']); ?>">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Kode Barang -->
            <div>
                <label for="kode_barang" class="block mb-2 text-sm font-medium text-gray-900">
                    Kode Barang <span class="text-red-600">*</span>
                </label>
                <input type="text" id="kode_barang" name="kode_barang" 
                       value="<?php echo htmlspecialchars($data['kode_barang']); ?>"
                       class="bg-gray-50 border <?php echo isset($errors['kode_barang']) ? 'border-red-500' : 'border-gray-300'; ?> text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" 
                       placeholder="Contoh: BRG001">
                <?php if (isset($errors['kode_barang'])): ?>
                    <p class="mt-2 text-sm text-red-600">
                        <i class="fas fa-exclamation-circle mr-1"></i><?php echo $errors['kode_barang']; ?>
                    </p>
                <?php endif; ?>
                <p class="mt-2 text-sm text-gray-500">Format: Huruf kapital dan angka (A-Z, 0-9)</p>
            </div>
            
            <!-- Nama Barang -->
            <div>
                <label for="nama_barang" class="block mb-2 text-sm font-medium text-gray-900">
                    Nama Barang <span class="text-red-600">*</span>
                </label>
                <input type="text" id="nama_barang" name="nama_barang" 
                       value="<?php echo htmlspecialchars($data['nama_barang']); ?>"
                       class="bg-gray-50 border <?php echo isset($errors['nama_barang']) ? 'border-red-500' : 'border-gray-300'; ?> text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" 
                       placeholder="Contoh: Laptop ASUS ROG">
                <?php if (isset($errors['nama_barang'])): ?>
                    <p class="mt-2 text-sm text-red-600">
                        <i class="fas fa-exclamation-circle mr-1"></i><?php echo $errors['nama_barang']; ?>
                    </p>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Kategori -->
            <div>
                <label for="kategori" class="block mb-2 text-sm font-medium text-gray-900">
                    Kategori <span class="text-red-600">*</span>
                </label>
                <input type="text" id="kategori" name="kategori" 
                       value="<?php echo htmlspecialchars($data['kategori']); ?>"
                       class="bg-gray-50 border <?php echo isset($errors['kategori']) ? 'border-red-500' : 'border-gray-300'; ?> text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" 
                       placeholder="Contoh: Elektronik">
                <?php if (isset($errors['kategori'])): ?>
                    <p class="mt-2 text-sm text-red-600">
                        <i class="fas fa-exclamation-circle mr-1"></i><?php echo $errors['kategori']; ?>
                    </p>
                <?php endif; ?>
            </div>
            
            <!-- Harga -->
            <div>
                <label for="harga" class="block mb-2 text-sm font-medium text-gray-900">
                    Harga <span class="text-red-600">*</span>
                </label>
                <input type="number" id="harga" name="harga" 
                       value="<?php echo htmlspecialchars($data['harga']); ?>"
                       step="0.01" min="0"
                       class="bg-gray-50 border <?php echo isset($errors['harga']) ? 'border-red-500' : 'border-gray-300'; ?> text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" 
                       placeholder="0">
                <?php if (isset($errors['harga'])): ?>
                    <p class="mt-2 text-sm text-red-600">
                        <i class="fas fa-exclamation-circle mr-1"></i><?php echo $errors['harga']; ?>
                    </p>
                <?php endif; ?>
            </div>
            
            <!-- Stok -->
            <div>
                <label for="stok" class="block mb-2 text-sm font-medium text-gray-900">
                    Stok <span class="text-red-600">*</span>
                </label>
                <input type="number" id="stok" name="stok" 
                       value="<?php echo htmlspecialchars($data['stok']); ?>"
                       min="0"
                       class="bg-gray-50 border <?php echo isset($errors['stok']) ? 'border-red-500' : 'border-gray-300'; ?> text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" 
                       placeholder="0">
                <?php if (isset($errors['stok'])): ?>
                    <p class="mt-2 text-sm text-red-600">
                        <i class="fas fa-exclamation-circle mr-1"></i><?php echo $errors['stok']; ?>
                    </p>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Deskripsi -->
        <div>
            <label for="deskripsi" class="block mb-2 text-sm font-medium text-gray-900">
                Deskripsi
            </label>
            <textarea id="deskripsi" name="deskripsi" rows="4" 
                      class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border <?php echo isset($errors['deskripsi']) ? 'border-red-500' : 'border-gray-300'; ?> focus:ring-blue-500 focus:border-blue-500" 
                      placeholder="Deskripsi detail barang..."><?php echo htmlspecialchars($data['deskripsi']); ?></textarea>
            <?php if (isset($errors['deskripsi'])): ?>
                <p class="mt-2 text-sm text-red-600">
                    <i class="fas fa-exclamation-circle mr-1"></i><?php echo $errors['deskripsi']; ?>
                </p>
            <?php endif; ?>
        </div>
        
        <!-- Buttons -->
        <div class="flex items-center justify-end space-x-4 pt-4 border-t">
            <a href="detail.php?id=<?php echo $id; ?>" class="text-gray-700 bg-gray-200 hover:bg-gray-300 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center">
                <i class="fas fa-times mr-2"></i>Batal
            </a>
            <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center">
                <i class="fas fa-save mr-2"></i>Perbarui Data
            </button>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>