<?php
$conn = mysqli_connect("localhost", "root", "", "simbs");


// fungsi untuk menampilkan data dari database
function query($query){
    global $conn;

    $result = mysqli_query($conn, $query);
    $rows = [];
    while( $row = mysqli_fetch_assoc($result) ) {
        $rows[] = $row;
    }
    return $rows;
}

// fungsi untuk mendapatkan semua buku dengan kategori
function getAllBuku() {
    $query = "SELECT buku.*, kategori.nama_kategori 
        FROM buku
        LEFT JOIN kategori ON buku.id_kategori = kategori.id_kategori
        ORDER BY buku.id DESC
    ";
    return query($query);
}


// fungsi untuk menambahkan data ke database
function tambah_data($data){
    global $conn;


    $id = $data['id'];
    $judul = $data['judul'];
    $penulis = $data['penulis'];
    $tanggal_terbit = $data['tanggal_terbit'];
    $penerbit = $data ['penerbit'];
    $kategori = $data["id_kategori"];
    $harga = $data ['harga'];
    $tanggal = date("Y-m-d");

    // $gambar = $data['gambar'];

    // upload gambar
    $gambar = upload_gambar($id, $judul);  // outputnya adalah id_judul.eksentsi
    if( !$gambar ) {
        return false;
    }

    $query = "INSERT INTO buku (id, judul, penulis, tanggal_terbit, penerbit, id_kategori, harga, gambar, tanggal_input)
                  VALUES ('$id', '$judul', '$penulis', '$tanggal_terbit', '$penerbit', '$kategori', '$harga', '$gambar', '$tanggal')
                 ";
    mysqli_query($conn, $query);


    return mysqli_affected_rows($conn);    
}

// fungsi untuk upload gambar
function upload_gambar($id, $judul) {


    // setting gambar
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];


    // cek apakah tidak ada gambar yang diupload
    if( $error === 4 ) {
        echo "<script>
                alert('pilih gambar terlebih dahulu!');
              </script>";
        return false;
    }


    // cek apakah yang diupload adalah gambar
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));
    if( !in_array($ekstensiGambar, $ekstensiGambarValid) ) {
        echo "<script>
                alert('yang anda upload bukan gambar!');
              </script>";
        return false;
    }


    // cek jika ukurannya terlalu besar
    // maks --> 5MB
    if( $ukuranFile > 5000000 ) {
        echo "<script>
                alert('ukuran gambar terlalu besar!');
              </script>";
        return false;
    }


    // lolos pengecekan, gambar siap diupload
    // generate nama gambar baru
    $namaFileBaru = $nim . "_" . $nama;
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiGambar;


    move_uploaded_file($tmpName, 'img/' . $namaFileBaru);


    return $namaFileBaru;
}


// fungsi untuk menghapus data dari database
function hapus_data($id){
    global $conn;


    $query = "DELETE FROM buku WHERE id = $id";


    $result = mysqli_query($conn, $query);


    return mysqli_affected_rows($conn);    
}




// fungsi untuk mengubah data dari database
function ubah_data($data){
    global $conn;

    $id         = $data["id"];
    $judul      = htmlspecialchars($data["judul"]);
    $penulis    = htmlspecialchars($data["penulis"]);
    $tgl_terbit = $data["tanggal_terbit"];
    $penerbit   = htmlspecialchars($data["penerbit"]);
    $kategori   = $data["id_kategori"];
    $harga      = $data["harga"];
    $gambar     = htmlspecialchars($data["gambar"]);

    $query = "UPDATE buku SET
                judul='$judul',
                penulis='$penulis',
                tanggal_terbit='$tgl_terbit',
                penerbit='$penerbit',
                id_kategori='$kategori',
                harga='$harga',
                gambar='$gambar'
              WHERE id=$id";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}



// fungsi untuk mencari buku
function cari_buku($keyword) {
    global $conn;
    $query = "SELECT buku.*, kategori.kategori 
        FROM buku
        LEFT JOIN kategori ON buku.id_kategori = kategori.id_kategori
        WHERE 
            judul LIKE '%$keyword%' OR
            penulis LIKE '%$keyword%' OR
            penerbit LIKE '%$keyword%' OR
            harga LIKE '%$keyword%' OR
            stok LIKE '%$keyword%' OR
            kategori.kategori LIKE '%$keyword%'
    ";
    return query($query);
}

// fungsi untuk register
function register($data){
    global $conn;


    $username = strtolower($data['username']);
    $email = $data['email'];
    $password = mysqli_real_escape_string($conn, $data['password']);

    // query untuk ngecek username yang diinputkan oleh user di database
    $query = mysqli_query($conn, "SELECT username FROM user WHERE username = '$username'");
    $result = mysqli_fetch_assoc($query);


    if($result != NULL){
        return "Username sudah terdaftar, gunakan yang lain!";
    }


    // enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);


    // tambahkan userbaru ke database
    mysqli_query($conn, "INSERT INTO user (username, email, password) VALUES('$username', '$email', '$password')");

    mysqli_query($conn, "INSERT INTO user (username, email, password) VALUES('$username', '$email', '$password')");
    if (strlen($data['password']) < 8) {
    return "Password harus mengandung minimal 8 karakter!";
}


    return true;function register($data){
    global $conn;

    $username = strtolower($data['username']);
    $email = $data['email'];
    $password = mysqli_real_escape_string($conn, $data['password']);

    // Cek panjang password dulu
    if (strlen($password) < 8) {
        return "Password harus mengandung minimal 8 karakter!";
    }

    // cek username apakah sudah ada
    $query = mysqli_query($conn, "SELECT username FROM user WHERE username = '$username'");
    $result = mysqli_fetch_assoc($query);

    if($result != NULL){
        return "Username sudah terdaftar, gunakan yang lain!";
    }

    // enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);

    // Simpan user
    mysqli_query($conn, "INSERT INTO user (username, email, password)
                         VALUES('$username', '$email', '$password')");

    return mysqli_affected_rows($conn) > 0;
}

}

// fungsi untuk login
function login($data){
    global $conn;


    $username = $data['username'];
    $password = $data['password'];


    $query = "SELECT * FROM user WHERE username = '$username'";
    $result = mysqli_query($conn, $query);


    if(mysqli_num_rows($result) === 1){
        $row = mysqli_fetch_assoc($result);


        if(password_verify($password, $row['password'])){
           $_SESSION["login"] = true;
           $_SESSION["username"] = $row['username'];
            return true;
        } else {
           
            return "salah password!";
        }


    }else{
        return "username salah!";
    }
}


// =============================
// CRUD KATEGORI
// =============================

// ambil semua kategori
function getAllKategori() {
    return query("SELECT * FROM kategori ORDER BY id_kategori DESC");
}

// ambil kategori berdasarkan id
function getKategoriById($id) {
    return query("SELECT * FROM kategori WHERE id_kategori = $id")[0];
}

// tambah kategori
function tambah_kategori($data) {
    global $conn;
    $nama = htmlspecialchars($data["nama_kategori"]);

    $query = "INSERT INTO kategori (nama_kategori) VALUES ('$nama')";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// ubah kategori
function ubah_kategori($data) {
    global $conn;

    $id = $data["id_kategori"];
    $nama = htmlspecialchars($data["nama_kategori"]);

    $query = "UPDATE kategori SET nama_kategori = '$nama' WHERE id_kategori = $id";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// hapus kategori
function hapus_kategori($id) {
    global $conn;

    mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori = $id");
    return mysqli_affected_rows($conn);
}

?>