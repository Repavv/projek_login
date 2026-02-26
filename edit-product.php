<?php
//session_start();
$kode_barang = $_GET['kode_barang'] ?? '';
foreach ($_SESSION['products'] as $index => $product) {
    if ($product['kode_barang'] === $kode_barang) {
        $product_edit = $_SESSION['products'] [$index] ;
        break;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_barang = $_POST['nama_barang'] ?? '';
    $kategori = $_POST['kategori'] ?? '';
    $harga = $_POST['harga'] ?? '';
    $stok = $_POST['stok'] ?? '';
    $satuan = $_POST['satuan'] ?? '';
        foreach ($_SESSION['products'] as $index => $product) {
            if ($product['kode_barang'] === $kode_barang) {
                $_SESSION['products'][$index] = [
                    'kode_barang' => $kode_barang,
                    'nama_barang' => $nama_barang,
                    'kategori' => $kategori,
                    'harga' => $harga,
                    'stok' => $stok,
                    'satuan' => $satuan
                ];
                break;
            }
        }
        header("Location: dashboard.php?page=listproducts&group=produk");
}
?>
<style>
    /* Card */
    .card {
        background: #ffffff;
        padding: 30px;
        border-radius: 10px;
        max-width: 720px;
    /* INI KUNCINYA */
        margin-right: auto;
        margin-left: 0;

        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
    }


    /* Judul */
    .card h3 {
        margin-bottom: 20px;
        border-bottom: 1px solid #ddd;
        padding-bottom: 10px;
    }
    /* Form */
    .form-group {
    margin-bottom: 15px;
    }
    label {
    display: block;
    font-weight: bold;
    margin-bottom: 6px;
    }
    select,input {
    width: 100%;
    background-color: white;
    padding: 10px;
    border-radius: 5px;
    border: 1px solid #ccc;
    }
    input:focus {
    outline: none;
    border-color: #3498db;
    }
    /* Tombol */
    .btn {
    padding: 10px 16px;
    border-radius: 5px;
    text-decoration: none;
    color: white;
    border: none;
    cursor: pointer;
    font-size: 14px;
    }
    .btn-tambah {
    background: #27ae60;
    }
    .btn-tambah:hover {
    background: #219150;
    }
    .btn-hapus {
    background: #c0392b;
    }
    .btn-hapus:hover {
    background: #a93226;
    }

    </style>

<h3> Edit Produk </h3>

<form method="post">
    <div class="form-group">
        <label>Kode Barang</label>
        <input type="text" name="kode_barang" placeholder="" value="<?php echo $kode_barang; ?>" readonly>
    </div>

    <div class="form-group">
        <label>Nama barang</label>
        <input type="text" name="nama_barang" placeholder="" value="<?php echo $product_edit['nama_barang'] ?? ''; ?>" required>
    </div>

    <div class="form-group">
        <label>Kategori</label>
        <select name="kategori" required>
            <option value="<?php echo $product_edit['kategori'] ?? ''; ?>"><?php echo $product_edit['kategori'] ?? ''; ?></option>
            <option value="Elektronik">Elektronik</option>
            <option value="Pakaian">Pakaian</option>
            <option value="Makanan">Makanan</option>
            <option value="Minuman">Minuman</option>
            <option value="Alat Tulis">Alat Tulis</option>
</select>
<div class="form-group">
            <label>Harga</label>
            <input type="number" name="harga" placeholder="" value="<?php echo $product_edit['harga']; ?>" required>
        </div>
        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" placeholder="" value="<?php echo $product_edit['stok']; ?>" required>
        </div>
        <div class="form-group">
            <label>Satuan</label>
            <select name="satuan" required>
                <option value="">-- Pilih Satuan --</option>
                <option value="pcs" <?php echo ($product_edit['satuan'] == 'pcs') ? 'selected' : ''; ?>>pcs</option>
                <option value="box" <?php echo ($product_edit['satuan'] == 'box') ? 'selected' : ''; ?>>box</option>
                <option value="kg" <?php echo ($product_edit['satuan'] == 'kg') ? 'selected' : ''; ?>>kg</option>
                <option value="liter" <?php echo ($product_edit['satuan'] == 'liter') ? 'selected' : ''; ?>>liter</option>
            </select>
        </div>
</div>
 <button type="submit" name="simpan" class="btn btn-tambah">Update</button>
 <a href="dashboard.php?page=listproduct&group=produk" class="btn btn-hapus">Batal</a>
</form>
</div>
