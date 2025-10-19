<div class="card">
    <h2>Data Anggota</h2>
    
    <?php
    if(isset($_POST['tambah_anggota'])) {
        $nama = $_POST['nama'];
        $email = $_POST['email'];
        $telepon = $_POST['telepon'];
        $alamat = $_POST['alamat'];
        
        mysqli_query($conn, "INSERT INTO anggota (nama, email, telepon, alamat) 
            VALUES ('$nama', '$email', '$telepon', '$alamat')");
        
        echo '<div class="success">Anggota berhasil ditambahkan!</div>';
    }
    
    if(isset($_GET['hapus_anggota'])) {
        $id_anggota = $_GET['hapus_anggota'];
        mysqli_query($conn, "DELETE FROM anggota WHERE id_anggota = '$id_anggota'");
        echo '<div class="success">Anggota berhasil dihapus!</div>';
    }
    ?>
    
    <form method="POST" style="margin-bottom: 2rem; padding: 1rem; background: #f8f9fa; border-radius: 8px;">
        <h3>Tambah Anggota Baru</h3>
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" required>
        </div>
        
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email">
        </div>
        
        <div class="form-group">
            <label>Telepon</label>
            <input type="text" name="telepon">
        </div>
        
        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat"></textarea>
        </div>
        
        <button type="submit" name="tambah_anggota">Tambah Anggota</button>
    </form>
    
    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Telepon</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        <?php
        $anggota = mysqli_query($conn, "SELECT * FROM anggota ORDER BY nama");
        $no = 1;
        while($row = mysqli_fetch_assoc($anggota)) {
            echo '<tr>';
            echo '<td>'.$no++.'</td>';
            echo '<td>'.$row['nama'].'</td>';
            echo '<td>'.$row['email'].'</td>';
            echo '<td>'.$row['telepon'].'</td>';
            echo '<td>'.$row['alamat'].'</td>';
            echo '<td>
                    <a href="index.php?page=anggota&hapus_anggota='.$row['id_anggota'].'" 
                       onclick="return confirm(\'Yakin hapus anggota?\')">Hapus</a>
                  </td>';
            echo '</tr>';
        }
        ?>
    </table>
</div>