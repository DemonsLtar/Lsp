<?php
    function readData() { //membaca data pada file galery.json
        $simpan = "galery.json"; //Menyimpan nama file JSON ke dalam variabel $simpan
        if (!file_exists($simpan)){ //Mengecek apakah file tersebut sudah tersedia di folder. Tanda ! berarti: Jika file belum ada.
            // Jika File Belum Ada → Buat File Kosong
            file_put_contents($simpan, json_encode([])); //json_encode([]) (array ke object) → membuat JSON array kosong: file_put_contents() → membuat file baru dengan isi [] Jadi kalau galery.json belum ada, sistem otomatis membuat file kosong agar tidak error saat dibaca.
        }
        $data = file_get_contents($simpan); //file_get_contents(): Membaca seluruh isi file dan Mengembalikannya dalam bentuk string
        return json_decode($data, true); //json_decode() (object ke array): Mengubah JSON string menjadi array PHP. Parameter kedua true artinya: Mengembalikan dalam bentuk array asosiatif, bukan object. Tanpa true → hasilnya object, Dengan true → hasilnya array
    }
    function saveData($data){ //menyimpan data ke file galery.json. Function saveData() akan menerima satu parameter data yang akan disimpan
        file_put_contents( //file_put_contents() digunakan untuk: Membuat file jika belum ada, Menulis isi ke file, Menimpa isi lama jika file sudah ada. Jadi setiap kali fungsi ini dipanggil, isi galery.json akan diperbarui.
            "galery.json",
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) // `json_encode()`  Mengubah array PHP menjadi format JSON. `JSON_PRETTY_PRINT` Membuat JSON rapi dan mudah dibaca (ada indentasi).
        );
    }

    //memproses data dari input dan menyimpan ke dalam file galery.json
    $error = [];
    if (isset($_POST['plus'])){
        // Ambil semua nilai di dalam input
        $name = $_POST["name"];
        $gambar = $_POST["gambar"];
        $kategori = $_POST["kategori"];
        $deskripsi = $_POST["deskripsi"];
        
        // Validasi input nama
        if (empty($name)){
            $error[] = "ISI NAMA NAMA";
        }
        // Validasi input gambar
        if ($gambar == ""){
            $error[] = "ISI LINK GAMBARNYA";
        } else if (!filter_var($gambar, FILTER_VALIDATE_URL)){ // filter_var() memastikan: URL benar-benar valid (misalnya ada http/https).
            $error[] = "LINK GAMBAR KAGA VALID";
        } else {
            $allowedExtensions = ['jpg']; // Daftar ekstensi yang diizinkan (hanya jpg)
            $ext=strtolower(pathinfo(parse_url($gambar, PHP_URL_PATH),PATHINFO_EXTENSION)); // - `parse_url(..., PHP_URL_PATH)` → ambil path URL. //- `pathinfo(..., PATHINFO_EXTENSION)` → ambil ekstensi file. //- `strtolower()` → ubah ke huruf kecil.

            // Validasi ekstensi gambar
        if (!in_array($ext, $allowedExtensions)){
            $error[] = "LINK GAMBAR BUKAN JPG";
        }
        };
        
        // Jika tidak ada error, simpan data
        if (empty($error)){
            $data = readData();
            $data[] = [
                "id" => time(), // `time()` menghasilkan timestamp unik berdasarkan waktu saat ini, sehingga setiap buku yang ditambahkan akan memiliki ID yang berbeda.
                "name" => $name,
                "gambar" => $gambar,
                "kategori" => $kategori,
                "deskripsi" => $deskripsi,
                
            ];
            saveData($data);    // Simpan data ke file galery.json
             header("Location: index.php");
             exit;
        }
    }
    // Memproses penghapusan data berdasarkan id yang dikirim melalui parameter GET
    if(isset($_GET["hapus"])){ // Mengecek apakah parameter "hapus" ada di URL. Jika ada, berarti pengguna ingin menghapus item tertentu.
    $id=$_GET["hapus"]; // Mengambil nilai ID dari parameter "hapus" di URL.
    $data=readData(); // Membaca data dari file galery.json untuk mendapatkan daftar item saat ini.

    $data=array_filter($data,function($item)use($id){ // `array_filter()` digunakan untuk menyaring elemen-elemen dalam array berdasarkan kondisi tertentu. Fungsi anonim (closure) digunakan untuk menentukan kondisi penyaringan. `use($id)` memungkinkan fungsi anonim untuk mengakses variabel $id yang didefinisikan di luar fungsi.
        return $item["id"] != $id; // Kondisi penyaringan: Hanya menyimpan item yang ID-nya tidak sama dengan ID yang ingin dihapus. Dengan kata lain, item dengan ID yang cocok akan dihapus dari array.
    });
    saveData($data); // Menyimpan kembali data yang sudah difilter ke file galery.json, sehingga item yang dihapus tidak lagi ada dalam data yang disimpan.
    header("Location: index.php");
    exit;
}
$data=readData(); //membaca file galery.json dan mengubah JSON menjadi array PHP
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    
    <div class="container py-4">
        <div class="mb-4">
    </div>

        <div class="card mb-4">
            <div class="card-body">
                <h2>Mini Recipe Gallery</h2> 

            <?php if (!empty($error)) : ?> <!-- Mengecek apakah ada error yang tersimpan dalam array $error. Jika ada, maka blok kode di dalamnya akan dijalankan untuk menampilkan pesan error kepada pengguna. -->
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($error as $errors) : ?> <!-- Melakukan perulangan pada setiap elemen dalam array $error. Setiap elemen error akan disimpan dalam variabel $errors selama perulangan berlangsung. -->
                            <li><?= $errors ?></li> <!-- Menampilkan setiap pesan error dalam bentuk item daftar (list item) di dalam elemen <ul>. Variabel $errors akan berisi pesan error yang sedang diproses dalam perulangan. -->
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
                
                <form action="" method="POST">
                    <div class="mb-3">
                        <input type="text" name="name" class="form-control" placeholder="Nama Makanan (contoh: Nasi Goreng)"/> <!-- inputan gsn nama makan -->
                    </div>

                    <div class="mb-3">
                        <input type="text" name="gambar" class="form-control" placeholder="Link Gambar.jpg"/> <!-- inputan gsn link gambar -->
                    </div>

                    <div class="row mb-3">
                    <div class="col">
                        <select name="kategori" class="form-select"> <!-- inputan gsn mempilih kategori makananny -->
                            <option value="Makanan Berat">Makanan Berat</option>
                            <option value="Snack">Snack</option>
                            <option value="Minuman">Minuman</option>
                        </select>
                    </div>

                    <div class="py-3">
                        <textarea name="deskripsi" class="form-control" placeholder="Deskripsi singkat resep"></textarea> <!-- inputan gsn deskripsi resep -->
                    </div>
                    </div>

                    <button type="submit" name="plus" class="btn btn-success w-100"> <!-- tombol menyimpan/submit form supaya nempel di url yg kena ny di proses lagi pakai php datany -->
                        Simpan K Gallery
                    </button>
                </form>
            </div>
            <div class="text-center mb-4">
                <button class="btn btn-primary filter-btn"data-filter="Semua">Semua</button> <!-- tombol filter untuk menampilkan semua kategori -->
                <button class="btn btn-primary filter-btn"data-filter="Makanan Berat">Makanan Berat</button> <!-- tombol filter untuk menampilkan kategori Makanan Berat -->
                <button class="btn btn-primary filter-btn"data-filter="Snack">Snack</button> <!-- tombol filter untuk menampilkan kategori Snack -->
                <button class="btn btn-primary filter-btn"data-filter="Minuman">Minuman</button> <!-- tombol filter untuk menampilkan kategori Minuman -->
            </div>
        </div>

        <div class="row">
            <?php foreach($data as $item) : ?>  <!-- loop untuk menampilkan setiap item makanan -->
                <div class="col-md-4 mb-4 card-item" data-kategori="<?= $item["kategori"] ?>"> <!-- data-kategori digunakan untuk menyimpan kategori dari setiap item makanan. Nilai data-kategori diambil dari $item["kategori"], yang merupakan kategori makanan yang sedang diproses dalam loop. -->
                    <div class="card h-100 shadow-md">
                        <img src="<?= $item["gambar"] ?>"style="height:200px; object-fit: cover;"/> <!-- menampilkan gambar makanan dengan mengambil URL gambar dari $item["gambar"]. Style CSS digunakan untuk mengatur tinggi gambar menjadi 200px dan memastikan gambar tetap proporsional dengan menggunakan object-fit: cover. -->

                        <div class="card-body text-center">
                            <h2 class="card-title"><?= $item["name"] ?></h2> <!-- menampilkan nama makanan dengan mengambil nilai dari $item["name"]. Nama makanan ditampilkan sebagai judul kartu (card title) di dalam elemen <h2>. -->
                            <p class="card-text"><?= $item["kategori"] ?></p> <!-- menampilkan kategori makanan dengan mengambil nilai dari $item["kategori"]. Kategori makanan ditampilkan sebagai teks biasa di dalam elemen <p> dengan kelas card-text. -->
                            <p class="card-text"><?= $item["deskripsi"] ?></p> <!-- menampilkan deskripsi makanan dengan mengambil nilai dari $item["deskripsi"]. Deskripsi makanan ditampilkan sebagai teks biasa di dalam elemen <p> dengan kelas card-text. -->
                            <a href="?hapus=<?=  $item['id'] ?>" class="btn btn-sm btn-danger" onclick ="return confirm('Yakin ingin menghapus?')"> <!-- membuat tombol hapus dengan menggunakan elemen <a>. URL untuk tombol hapus diatur dengan menambahkan parameter "hapus" yang berisi ID item yang ingin dihapus. Ketika tombol ini diklik, akan muncul konfirmasi dengan pesan "Yakin ingin menghapus?" sebelum melakukan tindakan penghapusan. -->
                                Hapus
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>  
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <!-- menggunakan javascript agar halaman tidak perlu memuat ulang (reload) -->
        <script>document.querySelectorAll(".filter-btn").forEach((button) => {
        button.addEventListener("click", function() {
            let kategori = this.dataset.filter; //this.dataset.filter mengambil nilai dari: data-filter="PC”

            document.querySelectorAll(".card-item").forEach((card) => {
                if (kategori === "Semua" || card.dataset.kategori === kategori) { //Tampilkan card jika: Tombol "Semua" diklik atau Kategori card sama dengan tombol yang diklik
                    card.style.display = "block";
                    
                } else {
                    card.style.display = "none";
            }
                });
            });
        });

        </script>
</body>
</html>