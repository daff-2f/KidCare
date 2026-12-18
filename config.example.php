<?php
class Database
{
    private $db = "NAMA_DATABASE";
    private $servername = "localhost";
    private $username = "USERNAME_DATABASE";
    private $password = "PASSWORD_DATABASE";
    private $dbname = "NAMA_DATABASE";
    private $port = "3306";

    public function __construct() // Method ajaib (magic method) yang otomatis berjalan saat objek new Database() dibuat.
    {
        try { // Memulai blok percobaan untuk menangkap error jika koneksi gagal.
            $this->db = new PDO("mysql:host=$this->servername;port=$this->port;dbname=$this->dbname", $this->username, $this->password); // Membuat koneksi PDO ke database MySQL.
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Mengatur PDO agar menampilkan exception ketika terjadi kesalahan query.
            return "Connected successfully"; // Mengembalikan pesan jika koneksi berhasil.
        } catch (Exception $e) { // Menangkap error jika koneksi database gagal.
            die("Connection failed: " . $e->getMessage()); // Menghentikan program dan menampilkan pesan error.
        }
    }

    public function show($tabel) // Method untuk mengambil seluruh data dari tabel.
    {
        $query = $this->db->prepare("SELECT * FROM $tabel"); // Menyiapkan perintah SELECT.
        $query->execute(); // Menjalankan query.
        $data = $query->fetchAll(); // Mengambil seluruh hasil query dalam bentuk array.
        return $data; // Mengembalikan data kepada pemanggil.
    }

    public function getWhere($tabel, $where) // Method untuk mengambil seluruh data berdasarkan kondisi tertentu.
    {
        $a = 0; // Menginisialisasi indeks array agar tidak undefined.
        $setCondition = []; // Menyiapkan array untuk menampung kondisi WHERE.

        foreach ($where as $key => $value) { // Mengulangi setiap pasangan kolom dan nilai pada kondisi.
            $setCondition[$a] = $key . "='" . $value . "'"; // Membentuk kondisi, misalnya username='daffa'.
            $a++; // Menaikkan indeks array.
        }

        $setCondition = implode(" AND ", $setCondition); // Menggabungkan semua kondisi menggunakan AND.
        $s = "SELECT * FROM $tabel WHERE $setCondition"; // Menyusun query SELECT dengan kondisi WHERE.

        $query = $this->db->prepare($s); // Menyiapkan query SQL.
        $query->execute(); // Menjalankan query.
        return $query->fetchAll(); // Mengembalikan seluruh data yang sesuai kondisi.
    }

    public function get($tabel, $where) // Method untuk mengambil maksimal satu baris data berdasarkan kondisi.
    {
        $a = 0; // Menginisialisasi indeks array agar tidak undefined.
        $setCondition = []; // Menyiapkan array untuk menampung kondisi WHERE.

        foreach ($where as $key => $value) { // Mengulangi setiap pasangan kolom dan nilai.
            $setCondition[$a] = $key . "='" . $value . "'"; // Membentuk kondisi pencarian.
            $a++; // Menaikkan indeks array.
        }

        $setCondition = implode(" AND ", $setCondition); // Menggabungkan kondisi menggunakan AND.
        $s = "SELECT * FROM $tabel WHERE $setCondition LIMIT 1"; // Menyusun query SELECT dengan batas satu data.

        $query = $this->db->prepare($s); // Menyiapkan query SQL.
        $query->execute(); // Menjalankan query.
        return $query->fetch(); // Mengembalikan satu baris data atau false jika tidak ditemukan.
    }

    public function countWhere($tabel, $where) // Method untuk menghitung jumlah data berdasarkan kondisi.
    {
        $a = 0; // Menginisialisasi indeks array.
        $setCondition = []; // Menyiapkan array kondisi WHERE.

        foreach ($where as $key => $value) { // Mengulangi setiap pasangan kolom dan nilai.
            $setCondition[$a] = $key . "='" . $value . "'"; // Membentuk kondisi pencarian.
            $a++; // Menaikkan indeks array.
        }

        $setCondition = implode(" AND ", $setCondition); // Menggabungkan seluruh kondisi menggunakan AND.
        $query = $this->db->prepare("SELECT * FROM $tabel WHERE $setCondition"); // Menyiapkan query SELECT berdasarkan kondisi.
        $query->execute(); // Menjalankan query.
        return $query->rowCount(); // Mengembalikan jumlah baris yang ditemukan.
    }

    public function del($tabel, $where) // Method untuk menghapus data berdasarkan kondisi tertentu.
    {
        $a = 0; // Menginisialisasi indeks array agar tidak undefined.
        $setCondition = []; // Menyiapkan array untuk menampung kondisi penghapusan.

        foreach ($where as $key => $value) { // Mengulangi setiap pasangan kolom dan nilai.
            $setCondition[$a] = $key . "='" . $value . "'"; // Membentuk kondisi penghapusan.
            $a++; // Menaikkan indeks array.
        }

        $setCondition = implode(" AND ", $setCondition); // Menggabungkan kondisi menggunakan AND.

        $query = $this->db->prepare("DELETE FROM $tabel WHERE $setCondition"); // Menyiapkan perintah DELETE.
        $query->execute(); // Menjalankan perintah penghapusan.
        return $query->rowCount(); // Mengembalikan jumlah data yang berhasil dihapus.
    }

    public function insert($table, $data = []) // Method untuk menambahkan data baru ke dalam tabel.
    {
        try { // Memulai blok penanganan error saat proses INSERT.
            $columnsArray = array_keys($data); // Mengambil nama kolom dari kunci array data.
            $columnsString = implode(',', $columnsArray); // Menggabungkan nama kolom dengan koma.
            $valuesArray = array_values($data); // Mengambil seluruh nilai data.
            $valuesCount = count($valuesArray); // Menghitung jumlah nilai yang akan dimasukkan.
            $valuesPlaceholder = ''; // Menyiapkan string untuk menampung tanda tanya (?).

            for ($i = 0; $i < $valuesCount; $i++) { // Mengulangi proses sesuai jumlah kolom.
                $valuesPlaceholder .= '?,'; // Menambahkan tanda ? sebagai placeholder setiap nilai.
            }

            $valuesPlaceholder = rtrim($valuesPlaceholder, ','); // Menghapus koma terakhir.
            $query = "INSERT INTO $table ($columnsString) VALUES ($valuesPlaceholder)"; // Menyusun query INSERT.
            $statement = $this->db->prepare($query); // Menyiapkan query INSERT.
            $statement->execute($valuesArray); // Menjalankan query dengan nilai data.
            return 1; // Mengembalikan 1 jika INSERT berhasil.

        } catch (\PDOException $e) { // Menangkap error khusus PDO.
            return 0; // Mengembalikan 0 jika INSERT gagal.
            die("Insert failed: " . $e->getMessage()); // Menampilkan pesan error jika terjadi kegagalan.
        }
    }

    public function save($tabel, $setvals = [], $condition = []) // Method untuk memperbarui data berdasarkan kondisi tertentu.
    {
        try { // Memulai blok percobaan UPDATE.
            $i = 0; // Menginisialisasi indeks array perubahan data.
            $setExp = []; // Menyiapkan array untuk menampung perubahan kolom.

            foreach ($setvals as $key => $value) { // Mengulangi setiap kolom dan nilai yang ingin diubah.
                $setExp[$i] = $key . "='" . $value . "'"; // Membentuk perintah perubahan, misalnya nama='Daffa'.
                $i++; // Menaikkan indeks array.
            }

            $setExp = implode(", ", $setExp); // Menggabungkan seluruh perubahan menggunakan koma.

            $a = 0; // Menginisialisasi indeks array kondisi WHERE.
            $setCondition = []; // Menyiapkan array untuk menampung kondisi pencarian.

            foreach ($condition as $key => $value) { // Mengulangi setiap kondisi pencarian.
                $setCondition[$a] = $key . "='" . $value . "'"; // Membentuk kondisi kolom dan nilai.
                $a++; // Menaikkan indeks array.
            }

            $setCondition = implode(" AND ", $setCondition); // Menggabungkan kondisi menggunakan AND.
            $stmt = $this->db->prepare("UPDATE $tabel SET $setExp WHERE $setCondition"); // Menyiapkan query UPDATE.
            $stmt->execute(); // Menjalankan query UPDATE.
            return 1; // Mengembalikan 1 jika UPDATE berhasil.

        } catch (Exception $e) { // Menangkap error jika proses UPDATE gagal.
            return 0; // Mengembalikan 0 sebagai tanda UPDATE gagal.
            echo $e->getMessage(); // Menampilkan pesan error.
        }
    }

    public function sql($sql) // Method untuk menjalankan query SQL khusus seperti JOIN, SELECT, atau query lainnya.
    {
        $query = $this->db->prepare($sql); // Menyiapkan query SQL.
        $query->execute(); // Menjalankan query.
        $data = $query->fetchAll(); // Mengambil seluruh hasil query.
        return $data; // Mengembalikan hasil query kepada pemanggil.
    }
}
?>