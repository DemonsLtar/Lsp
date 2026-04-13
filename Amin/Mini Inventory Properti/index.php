<?php
    function readData() { //membaca data pada file proper.json
        $simpan = "proper.json"; //Menyimpan nama file JSON ke dalam variabel $simpan
        if (!file_exists($simpan)){ 
            // Jika File Belum Ada → Buat File Kosong
            file_put_contents($simpan, json_encode([])); //json_encode([]) (array ke object)
        }
        $data = file_get_contents($simpan); //file_get_contents(): Membaca seluruh isi file dan Mengembalikannya dalam bentuk string
        return json_decode($data, true); //json_decode() (object ke array) true artiny array bukan object
    }
    function saveData($data){ 
        file_put_contents( 
            "proper.json",
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) //`JSON_PRETTY_PRINT` Membuat JSON rapi. `JSON_UNESCAPED_UNICODE` memastikan karakter Unicode tidak diubah menjadi escape sequence.
        );
    }

    $error = []; //menampung error
    if (isset($_POST['plus'])){
        // Ambil semua nilai di dalam input
        $name = $_POST["name"];
        $gambar = $_POST["gambar"];
        $kategori = $_POST["kategori"];
        $status = $_POST["status"];
        
        // Validasi input nama
        if (empty($name)){
            $error[] = "ISI NAMA NAMA PROPERTINYA";
        }
        // Validasi input gambar
        if ($gambar == ""){
            $error[] = "ISI LINK GAMBARNYA";
        } else if (!filter_var($gambar, FILTER_VALIDATE_URL)){ // filter_var() memastikan: URL benar-benar valid (misalnya ada http/https).
            $error[] = "LINK GAMBAR KAGA VALID";
        } else {
            $allowedExtensions = ['jpg'];
            $ext=strtolower(pathinfo(parse_url($gambar, PHP_URL_PATH),PATHINFO_EXTENSION)); // (parse_url(..., PHP_URL_PATH)) → ambil path URL. PATHINFO_EXTENSION → ambil ekstensi file.
            // Validasi ekstensi gambar
        if (!in_array($ext, $allowedExtensions)){ // in_array() digunakan untuk memeriksa apakah nilai $ext (ekstensi file) ada dalam array $allowedExtensions (daftar ekstensi yang diizinkan)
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
                "status" => $status,
                
            ];
            saveData($data);    // Simpan data ke file proper.json
             header("Location: index.php");
             exit;
        }
    }
    
    if(isset($_GET["hapus"])){ 
    $id=$_GET["hapus"]; // Mengambil nilai ID dari parameter "hapus" di URL.
    $data=readData(); // Membaca data dari file proper.json untuk mendapatkan daftar item saat ini.

    $data=array_filter($data,function($item)use($id){ //digunakan untuk menyaring elemen-elemen dalam array berdasarkan kondisi yg harus benar, jika salah akan dilewati.
        return $item["id"] != $id;
    });
    
    saveData($data);
    header("Location: index.php");
    exit;
}
$data=readData(); 
$editData = null;

if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    foreach ($data as $item) {
        if ($item['id'] == $id) {
            $editData = $item;
            break;
        }
    }
}
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST["name"];
    $gambar = $_POST["gambar"];
    $kategori = $_POST["kategori"];
    $status = $_POST["status"];

    // Validasi (boleh pakai yang sama)
    if (empty($name)) {
        $error[] = "ISI NAMA PROPERTINYA";
    }

    if ($gambar == "") {
        $error[] = "ISI LINK GAMBARNYA";
    } else if (!filter_var($gambar, FILTER_VALIDATE_URL)) {
        $error[] = "LINK GAMBAR KAGA VALID";
    }

    if (empty($error)) {
        $data = readData();

        foreach ($data as &$item) {
            if ($item['id'] == $id) {
                $item['name'] = $name;
                $item['gambar'] = $gambar;
                $item['kategori'] = $kategori;
                $item['status'] = $status;
            }
        }

        saveData($data);
        header("Location: index.php");
        exit;
    }
}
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
                <h2 class="text-center">Mini Inventory Properti</h2> 

            <?php if (!empty($error)) : ?> 
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($error as $errors) : ?> 
                            <li><?= $errors ?></li> 
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
                
                <form action="" method="POST">

                    <?php if ($editData): ?>
                        <input type="hidden" name="id" value="<?= $editData['id'] ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <input type="text" name="name" class="form-control" value="<?= $editData['name'] ?? '' ?>" placeholder="Nama Properti"/> 
                    </div>

                    <div class="mb-3">
                        <input type="text" name="gambar" class="form-control" value="<?= $editData['gambar'] ?? '' ?>" placeholder="Link Gambar.jpg"/> 
                    </div>

                    <div class="row mb-3">
                    <div class="col">
                        <select name="kategori" class="form-select">
                            <option value="Rumah" <?= ($editData['kategori'] ?? '') == 'Rumah' ? 'selected' : '' ?>>Rumah</option>
                            <option value="Ruko" <?= ($editData['kategori'] ?? '') == 'Ruko' ? 'selected' : '' ?>>Ruko</option>
                            <option value="Tanah" <?= ($editData['kategori'] ?? '') == 'Tanah' ? 'selected' : '' ?>>Tanah</option>
                        </select>
                    </div>

                    <div class="col">
                        <select name="status" class="form-select"> 
                            <option value="Tersedia" <?= ($editData['status'] ?? '') == 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                            <option value="Terjual" <?= ($editData['status'] ?? '') == 'Terjual' ? 'selected' : '' ?>>Terjual</option>
                        </select>
                    </div>
                    </div>

                    <button type="submit" name="<?= $editData ? 'update' : 'plus' ?>" class="btn btn-success w-100">
                        <?= $editData ? 'Update Properti' : 'Tambah Properti' ?>
                    </button>
                </form>
            </div>
            <div class="text-center mb-4">
                <button class="btn btn-primary filter-btn"data-filter="Semua">Semua</button> 
                <button class="btn btn-primary filter-btn"data-filter="Rumah">Rumah</button> 
                <button class="btn btn-primary filter-btn"data-filter="Ruko">Ruko</button> 
                <button class="btn btn-primary filter-btn"data-filter="Tanah">Tanah</button> 
                <button class="btn btn-primary filter-btn"data-filter="Tersedia">Tersedia</button> 
                <button class="btn btn-primary filter-btn"data-filter="Terjual">Terjual</button> 
            </div>
        </div>

        <div class="row">
            <?php foreach($data as $item) : ?>  
                <div class="col-md-4 mb-4 card-item" data-kategori="<?= $item["kategori"] ?>" data-status="<?= $item["status"] ?>"> 
                    <div class="card h-100 shadow-md">
                        <img src="<?= $item["gambar"] ?>"style="height:200px; object-fit: cover;"/> 

                        <div class="card-body text-center">
                            <h2 class="card-title"><?= $item["name"] ?></h2> 
                            <p class="card-text"><?= $item["kategori"] ?></p> 
                            <p class="card-text"><?= $item["status"] ?></p> 
                            <a href="?hapus=<?=  $item['id'] ?>" class="btn btn-sm btn-danger" onclick ="return confirm('Yakin ingin menghapus?')"> 
                                Hapus
                            </a>
                            <a href="?edit=<?= $item['id'] ?>" class="btn btn-sm btn-warning">
                                Edit
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>  
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <script>
            let currentKategori = null; // untuk nyimpen filter yg lagi aktif
            let currentStatus = null;

            document.querySelectorAll(".filter-btn").forEach((button) => {
                button.addEventListener("click", function () {
                    let filter = this.dataset.filter;

                    // RESET SEMUA
                    if (filter === "Semua") {
                        currentKategori = null; // reset filter
                        currentStatus = null;

                        resetButton();
                        applyFilter();
                        return;
                    }

                    // KATEGORI
                    if (["Rumah", "Ruko", "Tanah"].includes(filter)) {
                        currentKategori = filter;
                    }

                    // STATUS
                    if (["Tersedia", "Terjual"].includes(filter)) {
                        currentStatus = filter;
                    }

                    updateButton(this, filter);
                    applyFilter();
                });
            });

            function applyFilter() {
                document.querySelectorAll(".card-item").forEach((card) => {
                    let kategori = card.dataset.kategori;
                    let status = card.dataset.status;

                    let matchKategori = !currentKategori || kategori === currentKategori;
                    let matchStatus = !currentStatus || status === currentStatus;

                    if (matchKategori && matchStatus) {
                        card.style.display = "block";
                    } else {
                        card.style.display = "none";
                    }
                });
            }

            function resetButton() { 
                document.querySelectorAll(".filter-btn").forEach(btn => {
                    btn.classList.remove("btn-success");
                    btn.classList.add("btn-primary");
                });
            }

            // Update tampilan tombol berdasarkan filter yang diklik
            function updateButton(clickedBtn, filter) {
                // Reset hanya grupnya
                if (["Rumah", "Ruko", "Tanah"].includes(filter)) {
                    document.querySelectorAll(".filter-btn").forEach(btn => {
                        // Reset hanya tombol kategori
                        if (["Rumah","Ruko","Tanah"].includes(btn.dataset.filter)) {
                            btn.classList.remove("btn-success");
                            btn.classList.add("btn-primary");
                        }
                    });
                }

                // Reset grup status
                if (["Tersedia", "Terjual"].includes(filter)) {
                    document.querySelectorAll(".filter-btn").forEach(btn => {
                        // Reset hanya tombol status
                        if (["Tersedia","Terjual"].includes(btn.dataset.filter)) {
                            btn.classList.remove("btn-success");
                            btn.classList.add("btn-primary");
                        }
                    });
                }

                // Aktifkan tombol yg diklik
                clickedBtn.classList.remove("btn-primary");
                clickedBtn.classList.add("btn-success");
            }
        </script>
    </body>
</html>
<!--1. menambahkan fitur edit
    2. membuat fitur tambahan yg ad di filter data menjadi dua fitur, ketika ditekan "semua" maka akan tampil semua tapi kalo yg ditekan hanya bagian "tersedia" maka bagian tombol lainnya bakal muncul yg tersedia saja, begitu juga dengan "terjual" kalau hanya bagian "terjual" ditekan maka bagian lainnya bakal muncul yg terjual saja, ketika di tombol tersedia dipencet langsung berubah jadi tersedia -->