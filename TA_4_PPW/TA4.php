<?php
session_start();

// Inisialisasi array kontak
if (!isset($_SESSION['kontak'])) {
    $_SESSION['kontak'] = [];
}

$errors = [];
$success_message = '';
$edit_data = null;
$edit_id = -1;

//LOGIKA CREATE & UPDATE 
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_kontak'])) {
    $nama = trim($_POST['nama'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $id_edit_form = (int)($_POST['edit_id'] ?? -1);

    // Validasi Nama, Telepon, Email
    if (empty($nama)) {
        $errors[] = "Nama harus diisi.";
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $nama)) {
        $errors[] = "Nama hanya boleh mengandung huruf dan spasi.";
    }

    if (empty($telepon)) {
        $errors[] = "Nomor telepon harus diisi.";
    } elseif (!preg_match("/^[0-9]+$/", $telepon)) {
        $errors[] = "Nomor telepon hanya boleh mengandung angka.";
    }

    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    }

    if (empty($errors)) {
        $data_baru = [
            'nama' => htmlspecialchars($nama),
            'telepon' => htmlspecialchars($telepon),
            'email' => htmlspecialchars($email)
        ];
        
        
        $nama_bold = "<strong>" . $data_baru['nama'] . "</strong>";

        if ($id_edit_form >= 0 && isset($_SESSION['kontak'][$id_edit_form])) {
            // Proses EDIT
            $_SESSION['kontak'][$id_edit_form] = $data_baru;
            $success_message = "Kontak " . $nama_bold . " berhasil diperbarui!";
        } else {
            // Proses TAMBAH
            $_SESSION['kontak'][] = $data_baru;
            $success_message = "Kontak " . $nama_bold . " berhasil ditambahkan!";
        }
        
        // Simpan pesan flash dan redirect
        $_SESSION['success_message'] = $success_message;
        header("Location: TA4.php");
        exit();
    }
    
    if ($id_edit_form >= 0) {
        $edit_data = ['nama' => $nama, 'telepon' => $telepon, 'email' => $email];
        $edit_id = $id_edit_form;
    }
}

// LOGIKA DELETE 
if (isset($_GET['action']) && $_GET['action'] == 'hapus' && isset($_GET['id'])) {
    $id_hapus = (int)$_GET['id'];
    
    if (isset($_SESSION['kontak'][$id_hapus])) {
        $nama_hapus = $_SESSION['kontak'][$id_hapus]['nama'];
        unset($_SESSION['kontak'][$id_hapus]);
        // Reset index array setelah hapus
        $_SESSION['kontak'] = array_values($_SESSION['kontak']); 
        
        
        $nama_bold = "<strong>" . $nama_hapus . "</strong>";
        $_SESSION['success_message'] = "Kontak " . $nama_bold . " berhasil dihapus.";
    } 
    header("Location: TA4.php");
    exit();
}

// LOGIKA DATA EDIT 
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $edit_id = (int)$_GET['id'];
    
    if (isset($_SESSION['kontak'][$edit_id])) {
        $edit_data = $_SESSION['kontak'][$edit_id];
    } else {
        $errors[] = "ID kontak untuk edit tidak valid.";
        $edit_id = -1;
    }
}

// Mengambil pesan flash dan menghapusnya dari session
if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
if (isset($_SESSION['errors'])) {
    $errors = array_merge($errors, $_SESSION['errors']);
    unset($_SESSION['errors']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Manajemen Kontak TA4</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-8">
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-2xl">
        
        <h1 class="text-3xl font-extrabold text-white mb-6 p-4 rounded-lg 
                   bg-teal-600 text-center shadow-lg">
            Sistem Manajemen Kontak TA4
        </h1>
        
        <?php if (!empty($errors)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                <strong class="font-bold">Validasi Gagal!</strong>
                <ul class="list-disc ml-5 mt-2">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($success_message)): ?>
            <div class="bg-teal-100 border border-teal-400 text-teal-800 px-4 py-3 rounded mb-4" role="alert">
                <strong class="font-bold">Berhasil!</strong>
                <span class="block sm:inline"><?php echo $success_message; ?></span>
            </div>
        <?php endif; ?>
        
        <div class="mb-8 p-6 border border-gray-100 rounded-lg shadow-md">
            <h2 class="text-2xl font-semibold text-teal-700 mb-4 border-b pb-2">
                <?php echo ($edit_data ? 'Ubah Kontak' : 'Tambah Kontak Baru'); ?>
            </h2>
            
            <form method="POST" action="TA4.php" class="space-y-4">
                <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?>">
                
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700">Nama Lengkap:</label>
                    <input 
                        type="text" 
                        id="nama" 
                        name="nama" 
                        required
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-teal-500 focus:border-teal-500 sm:text-sm"
                        value="<?php echo htmlspecialchars($edit_data['nama'] ?? $_POST['nama'] ?? ''); ?>"
                    >
                </div>
                
                <div>
                    <label for="telepon" class="block text-sm font-medium text-gray-700">Nomor Telepon:</label>
                    <input 
                        type="tel" 
                        id="telepon" 
                        name="telepon" 
                        required
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-teal-500 focus:border-teal-500 sm:text-sm"
                        value="<?php echo htmlspecialchars($edit_data['telepon'] ?? $_POST['telepon'] ?? ''); ?>"
                    >
                </div>
                
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email (Opsional):</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-teal-500 focus:border-teal-500 sm:text-sm"
                        value="<?php echo htmlspecialchars($edit_data['email'] ?? $_POST['email'] ?? ''); ?>"
                    >
                </div>
                
                <div class="flex items-center space-x-4 pt-2">
                    <button 
                        type="submit" 
                        name="submit_kontak" 
                        class="px-4 py-2 text-white rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition duration-150 ease-in-out 
                               bg-teal-600 hover:bg-teal-700"
                    >
                        <?php echo ($edit_data ? 'Simpan Perubahan' : 'Tambah Kontak'); ?>
                    </button>
                    
                    <?php if ($edit_data): ?>
                        <a href="TA4.php" class="text-sm text-red-600 hover:text-red-800">Batal Edit</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="mb-8">
            <h2 class="text-2xl font-semibold text-teal-700 mb-4 border-b pb-2">Daftar Kontak (<?php echo count($_SESSION['kontak']); ?> Total)</h2>
            
            <?php if (empty($_SESSION['kontak'])): ?>
                <p class="text-gray-500 italic">Belum ada kontak yang tersimpan.</p>
            <?php else: ?>
                <div class="overflow-x-auto shadow-lg rounded-lg border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-teal-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-teal-800 uppercase tracking-wider">No.</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-teal-800 uppercase tracking-wider">Nama</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-teal-800 uppercase tracking-wider">Telepon</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-teal-800 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-teal-800 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php $no = 1; ?>
                            <?php foreach ($_SESSION['kontak'] as $id => $kontak): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo $no++; ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo $kontak['nama']; ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo $kontak['telepon']; ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo empty($kontak['email']) ? '-' : $kontak['email']; ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="TA4.php?action=edit&id=<?php echo $id; ?>" class="text-teal-600 hover:text-teal-800 mr-4">Edit</a>
                                        <a href="TA4.php?action=hapus&id=<?php echo $id; ?>" 
                                           onclick="return confirm('Yakin ingin menghapus kontak <?php echo addslashes($kontak['nama']); ?>?');"
                                           class="text-red-600 hover:text-red-800">Hapus</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        
    </div>
</body>
</html>