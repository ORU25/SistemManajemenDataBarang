<?php
require_once 'config.php';
require_once 'functions.php';

$page_title = 'Daftar Barang';
$current_page = 'index';

// Ambil koneksi database
$pdo = getConnection();

// Ambil parameter pencarian dan pagination
$search = get_param('search', '');
$page = get_param('page', 1);
$page = is_numeric($page) && $page > 0 ? (int)$page : 1;

// Query untuk menghitung total data
$count_query = "SELECT COUNT(*) as total FROM barang";
$params = [];

if (!empty($search)) {
    $count_query .= " WHERE kode_barang LIKE :search1 
                      OR nama_barang LIKE :search2 
                      OR kategori LIKE :search3
                      OR deskripsi LIKE :search4";
    $searchTerm = "%$search%";
    $params[':search1'] = $searchTerm;
    $params[':search2'] = $searchTerm;
    $params[':search3'] = $searchTerm;
    $params[':search4'] = $searchTerm;
}

$count_stmt = $pdo->prepare($count_query);
$count_stmt->execute($params);
$total_items = $count_stmt->fetchColumn();
$total_pages = ceil($total_items / ITEMS_PER_PAGE);

// MEmastikan halaman tidak melebihi total halaman
if ($page > $total_pages && $total_pages > 0) {
    $page = $total_pages;
}

// Hitung offset
$offset = ($page - 1) * ITEMS_PER_PAGE;
$limit = ITEMS_PER_PAGE;

// Query untuk mengambil data dengan pagination
$query = "SELECT * FROM barang";
$queryParams = [];

if (!empty($search)) {
    $query .= " WHERE kode_barang LIKE :search1 
                OR nama_barang LIKE :search2 
                OR kategori LIKE :search3
                OR deskripsi LIKE :search4";
    $searchTerm = "%$search%";
    $queryParams[':search1'] = $searchTerm;
    $queryParams[':search2'] = $searchTerm;
    $queryParams[':search3'] = $searchTerm;
    $queryParams[':search4'] = $searchTerm;
}
$query .= " ORDER BY created_at DESC LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($query);

// Bind search parameters jika ada
if (!empty($search)) {
    $stmt->bindValue(':search1', $searchTerm, PDO::PARAM_STR);
    $stmt->bindValue(':search2', $searchTerm, PDO::PARAM_STR);
    $stmt->bindValue(':search3', $searchTerm, PDO::PARAM_STR);
    $stmt->bindValue(':search4', $searchTerm, PDO::PARAM_STR);
}

// Bind pagination parameters
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$result = $stmt->fetchAll();

// Include header
include 'includes/header.php';

// Tampilkan flash message
$flash = get_flash('message');
?>

<!-- Flash Message -->
<?php if ($flash): ?>
    <div id="alert-message" role="alert" class="flex items-center p-4 mb-4 rounded-lg <?php echo $flash['type'] == 'success' ? 'text-green-800 bg-green-50' : 'text-red-800 bg-red-50'; ?>">
        <i class="fas <?php echo $flash['type'] == 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?> flex-shrink-0 w-5 h-5"></i>
        <span class="sr-only"><?php echo ucfirst($flash['type']); ?></span>
        <div class="ml-3 text-sm font-medium">
            <?php echo $flash['message']; ?>
        </div>
        <button type="button" class="ml-auto -mx-1.5 -my-1.5 rounded-lg focus:ring-2 p-1.5 inline-flex h-8 w-8 <?php echo $flash['type'] == 'success' ? 'bg-green-50 text-green-500 focus:ring-green-400 hover:bg-green-200' : 'bg-red-50 text-red-500 focus:ring-red-400 hover:bg-red-200'; ?>" data-dismiss-target="#alert-message" aria-label="Close">
            <span class="sr-only">Close</span>
            <i class="fas fa-times w-5 h-5"></i>
        </button>
    </div>
<?php endif; ?>

<!-- Header Section -->
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">
        <i class="fas fa-box-open text-blue-600 mr-2"></i>Daftar Barang
    </h1>
    <p class="text-gray-600">Kelola data barang dengan mudah dan efisien</p>
</div>

<!-- Search and Add Button -->
<div class="mb-6 flex flex-col sm:flex-row gap-4 justify-between items-center">
    <form method="GET" action="index.php" class="w-full sm:w-96">
        <label for="search" class="mb-2 text-sm font-medium text-gray-900 sr-only">Search</label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <i class="fas fa-search w-5 h-5 text-gray-500"></i>
            </div>
            <input type="search" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                   class="block w-full p-4 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-white focus:ring-blue-500 focus:border-blue-500" 
                   placeholder="Cari kode, nama, kategori...">
            <button type="submit" class="text-white absolute right-2.5 bottom-2.5 bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2">
                <i class="fas fa-search mr-1"></i>Cari
            </button>
        </div>
    </form>
    
    <a href="tambah.php" class="w-full sm:w-auto text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-3 text-center inline-flex items-center justify-center">
        <i class="fas fa-plus mr-2"></i>Tambah Barang
    </a>
</div>

<!-- Results Info -->
<?php if (!empty($search)): ?>
<div class="mb-4 p-4 text-sm text-blue-800 rounded-lg bg-blue-50" role="alert">
    <i class="fas fa-info-circle mr-2"></i>
    Menampilkan hasil pencarian untuk: <strong>"<?php echo htmlspecialchars($search); ?>"</strong> 
    (<?php echo $total_items; ?> data ditemukan)
    <a href="index.php" class="ml-2 font-medium underline hover:no-underline">Hapus filter</a>
</div>
<?php endif; ?>

<!-- Table -->
<div class="relative overflow-x-auto shadow-md sm:rounded-lg bg-white">
    <?php if (count($result) > 0): ?>
    <table class="w-full text-sm text-left text-gray-500">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3">No</th>
                <th scope="col" class="px-6 py-3">Kode Barang</th>
                <th scope="col" class="px-6 py-3">Nama Barang</th>
                <th scope="col" class="px-6 py-3">Kategori</th>
                <th scope="col" class="px-6 py-3">Harga</th>
                <th scope="col" class="px-6 py-3">Stok</th>
                <th scope="col" class="px-6 py-3">Dibuat</th>
                <th scope="col" class="px-6 py-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = $offset + 1;
            foreach ($result as $row): 
            ?>
            <tr class="bg-white border-b hover:bg-gray-50">
                <td class="px-6 py-4 font-medium"><?php echo $no++; ?></td>
                <td class="px-6 py-4 font-medium text-gray-900"><?php echo htmlspecialchars($row['kode_barang']); ?></td>
                <td class="px-6 py-4"><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                <td class="px-6 py-4">
                    <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">
                        <?php echo htmlspecialchars($row['kategori']); ?>
                    </span>
                </td>
                <td class="px-6 py-4"><?php echo format_rupiah($row['harga']); ?></td>
                <td class="px-6 py-4">
                    <span class="<?php echo $row['stok'] < 10 ? 'text-red-600 font-semibold' : ''; ?>">
                        <?php echo $row['stok']; ?>
                    </span>
                </td>
                <td class="px-6 py-4 text-xs"><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                <td class="px-6 py-4 text-center">
                    <div class="flex justify-center gap-2">
                        <a href="detail.php?id=<?php echo $row['id']; ?>" 
                           class="text-blue-600 hover:text-blue-900" 
                           title="Detail">
                            <i class="fas fa-eye text-lg"></i>
                        </a>
                        <a href="edit.php?id=<?php echo $row['id']; ?>" 
                           class="text-yellow-600 hover:text-yellow-900" 
                           title="Edit">
                            <i class="fas fa-edit text-lg"></i>
                        </a>
                        <button type="button" 
                                onclick="confirmDelete(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['nama_barang'], ENT_QUOTES); ?>')"
                                class="text-red-600 hover:text-red-900" 
                                title="Hapus">
                            <i class="fas fa-trash text-lg"></i>
                        </button>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
    <nav class="flex items-center justify-between p-4" aria-label="Table navigation">
        <span class="text-sm font-normal text-gray-500">
            Menampilkan 
            <span class="font-semibold text-gray-900"><?php echo $offset + 1; ?>-<?php echo min($offset + ITEMS_PER_PAGE, $total_items); ?></span> 
            dari 
            <span class="font-semibold text-gray-900"><?php echo $total_items; ?></span>
        </span>
        <ul class="inline-flex -space-x-px text-sm h-8">
            <!-- Previous Button -->
            <li>
                <a href="?page=<?php echo max(1, $page - 1); ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" 
                   class="flex items-center justify-center px-3 h-8 ml-0 leading-tight text-gray-500 bg-white border border-gray-300 rounded-l-lg hover:bg-gray-100 hover:text-gray-700 <?php echo $page <= 1 ? 'pointer-events-none opacity-50' : ''; ?>">
                    <i class="fas fa-chevron-left"></i>
                </a>
            </li>
            
            <!-- Page Numbers -->
            <?php
            $start_page = max(1, $page - 2);
            $end_page = min($total_pages, $page + 2);
            
            for ($i = $start_page; $i <= $end_page; $i++):
            ?>
            <li>
                <a href="?page=<?php echo $i; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" 
                   class="flex items-center justify-center px-3 h-8 leading-tight <?php echo $i == $page ? 'text-blue-600 border border-gray-300 bg-blue-50 hover:bg-blue-100 hover:text-blue-700' : 'text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700'; ?>">
                    <?php echo $i; ?>
                </a>
            </li>
            <?php endfor; ?>
            
            <!-- Next Button -->
            <li>
                <a href="?page=<?php echo min($total_pages, $page + 1); ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" 
                   class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 rounded-r-lg hover:bg-gray-100 hover:text-gray-700 <?php echo $page >= $total_pages ? 'pointer-events-none opacity-50' : ''; ?>">
                    <i class="fas fa-chevron-right"></i>
                </a>
            </li>
        </ul>
    </nav>
    <?php endif; ?>
    
    <?php else: ?>
    <!-- Empty State -->
    <div class="text-center py-12">
        <i class="fas fa-box-open text-gray-400 text-6xl mb-4"></i>
        <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada data</h3>
        <p class="text-gray-500 mb-4">
            <?php echo !empty($search) ? 'Tidak ditemukan data dengan kata kunci tersebut.' : 'Belum ada data barang. Silakan tambahkan data baru.'; ?>
        </p>
        <?php if (!empty($search)): ?>
            <a href="index.php" class="text-blue-600 hover:underline">Kembali ke daftar</a>
        <?php else: ?>
            <a href="tambah.php" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 inline-flex items-center">
                <i class="fas fa-plus mr-2"></i>Tambah Barang Pertama
            </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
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

// Close modal when clicking outside
document.getElementById('popup-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        this.classList.add('hidden');
        this.classList.remove('flex');
    }
});

// Close modal with button
document.querySelectorAll('[data-modal-hide="popup-modal"]').forEach(button => {
    button.addEventListener('click', function() {
        document.getElementById('popup-modal').classList.add('hidden');
        document.getElementById('popup-modal').classList.remove('flex');
    });
});
</script>

<?php
// Include footer
include 'includes/footer.php';
?>
