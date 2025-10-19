<div class="card">
    <h2>Peminjaman Buku</h2>
    
    <?php
    if(isset($_POST['pinjam'])) {
        $id_buku = $_POST['id_buku'];
        $id_anggota = $_POST['id_anggota'];
        $tanggal_pinjam = $_POST['tanggal_pinjam'];
        
        // Cek stok buku
        $stok = mysqli_query($conn, "SELECT stok FROM buku WHERE id_buku='$id_buku'")->fetch_assoc()['stok'];
        
        if($stok > 0) {
            mysqli_query($conn, "INSERT INTO peminjaman (id_buku, id_anggota, tanggal_pinjam) 
                VALUES ('$id_buku', '$id_anggota', '$tanggal_pinjam')");
            
            // Kurangi stok
            mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id_buku='$id_buku'");
            
            echo '<div class="success">Buku berhasil dipinjam!</div>';
        } else {
            echo '<div class="error">Stok buku habis!</div>';
        }
    }
    ?>
    
    <form method="POST">
        <div class="form-group">
            <label>Pilih Buku</label>
            <select name="id_buku" required>
                <option value="">-- Pilih Buku --</option>
                <?php
                $buku = mysqli_query($conn, "SELECT * FROM buku WHERE stok > 0");
                while($row = mysqli_fetch_assoc($buku)) {
                    echo '<option value="'.$row['id_buku'].'">'.$row['judul'].' (Stok: '.$row['stok'].')</option>';
                }
                ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Pilih Anggota</label>
            <select name="id_anggota" required>
                <option value="">-- Pilih Anggota --</option>
                <?php
                $anggota = mysqli_query($conn, "SELECT * FROM anggota");
                while($row = mysqli_fetch_assoc($anggota)) {
                    echo '<option value="'.$row['id_anggota'].'">'.$row['nama'].'</option>';
                }
                ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" value="<?php echo date('Y-m-d'); ?>" required>
        </div>
        
        <button type="submit" name="pinjam">Proses Peminjaman</button>
    </form>
</div>

<div class="card">
    <h3>Daftar Peminjaman Aktif</h3>
    <table>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Peminjam</th>
            <th>Tanggal Pinjam</th>
            <th>Status</th>
        </tr>
        <?php
        $peminjaman = mysqli_query($conn, 
            "SELECT p.*, b.judul, a.nama 
             FROM peminjaman p 
             JOIN buku b ON p.id_buku = b.id_buku 
             JOIN anggota a ON p.id_anggota = a.id_anggota 
             WHERE p.status='dipinjam'");
        
        $no = 1;
        while($row = mysqli_fetch_assoc($peminjaman)) {
            echo '<tr>';
            echo '<td>'.$no++.'</td>';
            echo '<td>'.$row['judul'].'</td>';
            echo '<td>'.$row['nama'].'</td>';
            echo '<td>'.$row['tanggal_pinjam'].'</td>';
            echo '<td>'.ucfirst($row['status']).'</td>';
            echo '</tr>';
        }
        ?>
    </table>
</div>