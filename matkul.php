<!-- Muhammad Hanif Nuruddin Jabbar | 202432042 -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Informasi Mata Kuliah Laboratorium</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 20px;">

    <h3>Informasi Mata Kuliah Laboratorium</h3>
    <p>Nama: Muhammad Hanif Nuruddin Jabbar</p>
    <p>NIM: [Masukkan NIM Kamu]</p>

    <form method="POST" action="">
        <label for="matkul">Nama Mata Kuliah :</label><br>
        <input type="text" name="matkul" id="matkul" placeholder="Contoh: Data Warehouse" required>
        <br><br>
        <button type="submit" name="cari">Cari</button>
    </form>
    <br>

    <?php
    if (isset($_POST['cari'])) {
        $input_matkul = strtolower(trim($_POST['matkul']));
        
        echo "<fieldset><legend>Hasil Pencarian</legend>";

        if ($input_matkul == "data warehouse") {
            echo "Laboratorium : Information Retrieval Laboratory<br>";
            echo "Nama Mata Kuliah : Data Warehouse<br>";
            echo "Kode : IRL-101<br>";
            echo "SKS : 3 SKS<br>";
            echo "Deskripsi : Mempelajari konsep dan arsitektur gudang data untuk analisis bisnis.";
        } 
        elseif ($input_matkul == "data mining") {
            echo "Laboratorium : Information Retrieval Laboratory<br>";
            echo "Nama Mata Kuliah : Data Mining<br>";
            echo "Kode : IRL-102<br>";
            echo "SKS : 3 SKS<br>";
            echo "Deskripsi : Ekstraksi pola dan informasi penting dari kumpulan data besar.";
        }
        elseif ($input_matkul == "pengantar big data") {
            echo "Laboratorium : Information Retrieval Laboratory<br>";
            echo "Nama Mata Kuliah : Pengantar Big Data<br>";
            echo "Kode : IRL-103<br>";
            echo "SKS : 3 SKS<br>";
            echo "Deskripsi : Pengenalan ekosistem dan alat pemrosesan data bervolume tinggi.";
        }
        elseif ($input_matkul == "pemrograman mobile") {
            echo "Laboratorium : Information Retrieval Laboratory<br>";
            echo "Nama Mata Kuliah : Pemrograman Mobile<br>";
            echo "Kode : IRL-104<br>";
            echo "SKS : 3 SKS<br>";
            echo "Deskripsi : Pengembangan aplikasi untuk perangkat bergerak pintar.";
        }
        elseif ($input_matkul == "pemrograman visual") {
            echo "Laboratorium : Software Engineering Laboratory<br>";
            echo "Nama Mata Kuliah : Pemrograman Visual<br>";
            echo "Kode : SEL-101<br>";
            echo "SKS : 3 SKS<br>";
            echo "Deskripsi : Pendekatan visual dalam merancang dan membangun antarmuka aplikasi.";
        }
        elseif ($input_matkul == "rekayasa perangkat lunak") {
            echo "Laboratorium : Software Engineering Laboratory<br>";
            echo "Nama Mata Kuliah : Rekayasa Perangkat Lunak<br>";
            echo "Kode : SEL-102<br>";
            echo "SKS : 3 SKS<br>";
            echo "Deskripsi : Metodologi siklus hidup pengembangan sistem dan perancangan perangkat lunak.";
        }
        elseif ($input_matkul == "pemrograman web") {
            echo "Laboratorium : Software Engineering Laboratory<br>";
            echo "Nama Mata Kuliah : Pemrograman Web<br>";
            echo "Kode : SEL-103<br>";
            echo "SKS : 3 SKS<br>";
            echo "Deskripsi : Mempelajari pengembangan aplikasi berbasis web. Mencakup HTML, CSS, PHP, dan koneksi ke database.";
        }
        elseif ($input_matkul == "basis data") {
            echo "Laboratorium : Software Engineering Laboratory<br>";
            echo "Nama Mata Kuliah : Basis Data<br>";
            echo "Kode : SEL-104<br>";
            echo "SKS : 3 SKS<br>";
            echo "Deskripsi : Konsep relational database management system (RDBMS) dan SQL.";
        } 
        else {
            $input_asli = htmlspecialchars($_POST['matkul']); 
            echo "Mata kuliah \"<strong>$input_asli</strong>\" tidak ditemukan.";
        }

        echo "</fieldset>";
    }
    ?>
</body>
</html>