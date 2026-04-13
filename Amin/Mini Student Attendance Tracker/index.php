<?php
    function readData() { //membaca data pada file kehadiran.json
        $simpan = "kehadiran.json"; //Menyimpan nama file JSON ke dalam variabel $simpan
        if (!file_exists($simpan)){ //Mengecek apakah file tersebut sudah tersedia di folder. Tanda ! berarti: Jika file belum ada.
            // Jika File Belum Ada → Buat File Kosong
            file_put_contents($simpan, json_encode([])); //json_encode([]) (array ke object) → membuat JSON array kosong: file_put_contents() → membuat file baru dengan isi [] Jadi kalau kehadiran.json belum ada, sistem otomatis membuat file kosong agar tidak error saat dibaca.
        }
        $data = file_get_contents($simpan); //file_get_contents(): Membaca seluruh isi file dan Mengembalikannya dalam bentuk string
        return json_decode($data, true); //json_decode() (object ke array): Mengubah JSON string menjadi array PHP. Parameter kedua true artinya: Mengembalikan dalam bentuk array asosiatif, bukan object. Tanpa true → hasilnya object, Dengan true → hasilnya array
    }
    function saveData($data){ //menyimpan data ke file kehadiran.json. Function saveData() akan menerima satu parameter data yang akan disimpan
        file_put_contents( //file_put_contents() digunakan untuk: Membuat file jika belum ada, Menulis isi ke file, Menimpa isi lama jika file sudah ada. Jadi setiap kali fungsi ini dipanggil, isi kehadiran.json akan diperbarui.
            "kehadiran.json",
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) // `json_encode()`  Mengubah array PHP menjadi format JSON (array ke object). `JSON_PRETTY_PRINT` Membuat JSON rapi dan mudah dibaca (ada indentasi).
        );
    }

    //memproses data dari input dan menyimpan ke dalam file kehadiran.json
    $error = [];
    if (isset($_POST['plus'])){
        // Ambil semua nilai di dalam input
        $name = $_POST["name"];
        $kelas = $_POST["kelas"];
        $jurusan = $_POST["jurusan"];
        $gambar = $_POST["gambar"];
        $kategori = $_POST["kategori"];
        
        // Validasi input nama
        if (empty($name)){
            $error[] = "ISI NAMA NAMA";
        }
        // Validasi input gambar
        if ($gambar == ""){
                $error[] = "ISI LINK GAMBARNYA";
            } else if (!filter_var($gambar, FILTER_VALIDATE_URL)){
                $error[] = "LINK GAMBAR KAGA VALID";
            } else {
                $allowedExtensions = ['jpg'];
                $ext = strtolower(pathinfo(parse_url($gambar, PHP_URL_PATH), PATHINFO_EXTENSION));

                // Validasi ekstensi gambar
                if (!in_array($ext, $allowedExtensions)){
                    $error[] = "LINK GAMBAR BUKAN JPG";
                }
            } 
        // Jika tidak ada error, simpan data
        if (empty($error)){
            $data = readData();
            $data[] = [
                "id" => time(), // `time()` menghasilkan timestamp unik berdasarkan waktu saat ini, sehingga setiap buku yang ditambahkan akan memiliki ID yang berbeda.
                "name" => $name,
                "kelas" => $kelas,
                "jurusan" => $jurusan,
                "gambar" => $gambar,
                "kategori" => $kategori,
                
            ];
            saveData($data);    // Simpan data ke file kehadiran.json
             header("Location: index.php");
             exit;
        }
    }
    // Memproses penghapusan data berdasarkan id yang dikirim melalui parameter GET
    if(isset($_GET["hapus"])){ // Mengecek apakah parameter "hapus" ada di URL. Jika ada, berarti pengguna ingin menghapus item tertentu.
    $id=$_GET["hapus"]; // Mengambil nilai ID dari parameter "hapus" di URL.
    $data=readData(); // Membaca data dari file kehadiran.json untuk mendapatkan daftar item saat ini.

    $data=array_filter($data,function($item)use($id){ // `array_filter()` digunakan untuk menyaring elemen-elemen dalam array berdasarkan kondisi tertentu. Fungsi anonim (closure) digunakan untuk menentukan kondisi penyaringan. `use($id)` memungkinkan fungsi anonim untuk mengakses variabel $id yang didefinisikan di luar fungsi.
        return $item["id"] != $id; // Kondisi penyaringan: Hanya menyimpan item yang ID-nya tidak sama dengan ID yang ingin dihapus. Dengan kata lain, item dengan ID yang cocok akan dihapus dari array.
    });
    saveData($data); // Menyimpan kembali data yang sudah difilter ke file kehadiran.json, sehingga item yang dihapus tidak lagi ada dalam data yang disimpan.
    header("Location: index.php");
    exit;
}
$data=readData(); //membaca file kehadiran.json dan mengubah JSON menjadi array PHP
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mini Student Attendance Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    
    <div class="container py-4">
        <div class="mb-4">
            <h2 class="fw-bold">Mini Student Attendance Tracker</h2>
        <p class="text-muted">Aplikasi Pendataan Kehadiran Siswa Kelas</p>
    </div>

        <div class="card mb-4">
            <div class="card-body">
                <h2>Tambah Kehadiran Siswa</h2> 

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
                        <input type="text" name="name" class="form-control" placeholder="Nama Siswa"/> <!-- inputan gsn nama makan -->
                    </div>

                    <div class="mb-3">
                        <input type="text" name="kelas" class="form-control" placeholder="Kelas"/> <!-- inputan gsn kelas -->
                    </div>

                    <div class="mb-3">
                        <input type="text" name="jurusan" class="form-control" placeholder="Jurusan"/> <!-- inputan gsn jurusan --> 
                    </div>

                    <div class="mb-3">
                        <input type="text" name="gambar" class="form-control" placeholder="URL Foto JPG"/> <!-- inputan gsn link gambar -->
                        <p class="text-muted">Contoh: https://example.com/foto.jpg</p>
                    </div>
                    

                    <div class="row mb-3">
                    <div class="col">
                        <select name="kategori" class="form-select"> <!-- inputan gsn meinput iny hadir/ijin/alpha -->
                            <option value="Hadir">Hadir</option>
                            <option value="Izin">Izin</option>
                            <option value="Alpha">Alpha</option>
                        </select>
                    </div>
                    </div>

                    <button type="submit" name="plus" class="btn btn-success w-100"> <!-- tombol menyimpan/submit form supaya nempel di url yg kena ny di proses lagi pakai php datany -->
                        Simpan Kehadiran
                    </button>
                </form>
            </div>
            <div class="mb-4 ms-3">
                <button class="btn btn-primary filter-btn"data-filter="Semua">Semua</button> <!-- tombol filter untuk menampilkan semua kategori -->
                <button class="btn btn-success filter-btn"data-filter="Hadir">Hadir</button> <!-- tombol filter untuk menampilkan kategori Hadir -->
                <button class="btn btn-warning filter-btn"data-filter="Izin">Izin</button> <!-- tombol filter untuk menampilkan kategori Izin -->
                <button class="btn btn-danger filter-btn"data-filter="Alpha">Alpha</button> <!-- tombol filter untuk menampilkan kategori Alpha -->
            </div>
        </div>

        <div class="row">
            <?php foreach($data as $item) : ?>  <!-- loop untuk menampilkan setiap item makanan -->
                <div class="col-md-4 mb-4 card-item" data-kategori="<?= $item["kategori"] ?>"> <!-- data-kategori digunakan untuk menyimpan kategori dari setiap item siswa. Nilai data-kategori diambil dari $item["kategori"], yang merupakan kategori makanan yang sedang diproses dalam loop. -->
                    <div class="card h-100 shadow-md">
                        <img src="<?= $item["gambar"] ?>"style="height:200px; object-fit: cover;"/> <!-- menampilkan gambar makanan dengan mengambil URL gambar dari $item["gambar"]. Style CSS digunakan untuk mengatur tinggi gambar menjadi 200px dan memastikan gambar tetap proporsional dengan menggunakan object-fit: cover. -->

                        <div class="card-body text-center d-flex flex-column gap-2">
                            <h2 class="card-title"><?= $item["name"] ?></h2> <!-- menampilkan nama makanan dengan mengambil nilai dari $item["name"]. Nama makanan ditampilkan sebagai judul kartu (card title) di dalam elemen <h2>. -->
                                <p class="card-text"><?= $item["kelas"] ?> - <?= $item["jurusan"] ?></p> <!-- menampilkan kelas dan jurusan siswa dengan mengambil nilai dari $item["kelas"] dan $item["jurusan"]. Mereka ditampilkan sebagai teks biasa di dalam elemen <p> dengan kelas card-text. -->
                                    <?php if ($item["kategori"] == "Hadir") { // Mengecek apakah kategori item saat ini adalah "Hadir". Jika ya, maka tombol dengan kelas btn-success (warna hijau) akan ditampilkan.
                                        echo '<button class="btn btn-success ">' . $item["kategori"] . '</button>';
                                    } elseif ($item["kategori"] == "Izin") { // Jika kategori item saat ini adalah "Izin", maka tombol dengan kelas btn-warning (warna kuning) akan ditampilkan.
                                        echo '<button class="btn btn-warning">' . $item["kategori"] . '</button>';
                                    } elseif ($item["kategori"] == "Alpha") { // Jika kategori item saat ini adalah "Alpha", maka tombol dengan kelas btn-danger (warna merah) akan ditampilkan.
                                        echo '<button class="btn btn-danger">' . $item["kategori"] . '</button>';
                                    }
                                    ?>
                            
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
            let kategori = this.dataset.filter; //this.dataset.filter mengambil nilai dari: data-filter="hadir”

            document.querySelectorAll(".card-item").forEach((card) => {
                if (kategori === "Semua" || card.dataset.kategori === kategori) { //Tampilkan card jika: Tombol "Semua" diklik atau Kategori card sama dengan tombol yang diklik
                    card.style.display = "block";
                    
                } else {
                    card.style.display = "none"; //Sembunyikan card jika kategori tidak cocok dengan tombol yang diklik
            }
                });
            });
        });

        </script>
</body>
</html>
<!-- 1. fix error yg pertama 2.mencari apa yg bpa ganti 3.inputan jurusan sama kelas dipisah, tapi dibagian tampilan tetap sama -->