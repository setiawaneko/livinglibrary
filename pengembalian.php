<div class="card">
    <h2>Pengembalian Buku</h2>
    
    <?php
    if(isset($_POST['kembali'])) {
        $id_peminjaman = $_POST['id_peminjaman'];
        $tanggal_kembali = $_POST['tanggal_kembali'];
        
        // Dapatkan id_buku dari peminjaman
        $peminjaman = mysqli_query($conn, "SELECT * FROM peminjaman WHERE id_peminjaman='$id_peminjaman'")->fetch_assoc();
        $id_buku = $peminjaman['id_buku'];
        
        // Update status peminjaman
        mysqli_query($conn, "UPDATE peminjaman SET status='dikembalikan', tanggal_kembali='$tanggal_kembali' 
                            WHERE id_peminjaman='$id_peminjaman'");
        
        // Tambah stok buku
        mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id_buku='$id_buku'");
        
        echo '<div class="success">Buku berhasil dikembalikan!</div>';
    }
    ?>
    
    <form method="POST">
        <div class="form-group">
            <label>Pilih Peminjaman</label>
            <select name="id_peminjaman" required>
                <option value="">-- Pilih Peminjaman --</option>
                <?php
                $peminjaman = mysqli_query($conn, 
                    "SELECT p.*, b.judul, a.nama 
                     FROM peminjaman p 
                     JOIN buku b ON p.id_buku = b.id_buku 
                     JOIN anggota a ON p.id_anggota = a.id_anggota 
                     WHERE p.status='dipinjam'");
                
                while($row = mysqli_fetch_assoc($peminjaman)) {
                    echo '<option value="'.$row['id_peminjaman'].'">'.$row['judul'].' - '.$row['nama'].'</option>';
                }
                ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" value="<?php echo date('Y-m-d'); ?>" required>
        </div>
        
        <button type="submit" name="kembali">Proses Pengembalian</button>
    </form>
</div>

<div class="card">
    <h3>Riwayat Pengembalian</h3>
    <table>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Peminjam</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
        </tr>
        <?php
        $pengembalian = mysqli_query($conn, 
            "SELECT p.*, b.judul, a.nama 
             FROM peminjaman p 
             JOIN buku b ON p.id_buku = b.id_buku 
             JOIN anggota a ON p.id_anggota = a.id_anggota 
             WHERE p.status='dikembalikan' 
             ORDER BY p.tanggal_kembali DESC");
        
        $no = 1;
        while($row = mysqli_fetch_assoc($pengembalian)) {
            echo '<tr>';
            echo '<td>'.$no++.'</td>';
            echo '<td>'.$row['judul'].'</td>';
            echo '<td>'.$row['nama'].'</td>';
            echo '<td>'.$row['tanggal_pinjam'].'</td>';
            echo '<td>'.$row['tanggal_kembali'].'</td>';
            echo '</tr>';
        }
        ?>
    </table>
</div>