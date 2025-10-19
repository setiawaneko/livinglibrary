<div class="card">
    <h2>Dashboard Perpustakaan</h2>
    
    <?php
    // Hitung statistik
    $total_buku = mysqli_query($conn, "SELECT COUNT(*) as total FROM buku")->fetch_assoc()['total'];
    $total_anggota = mysqli_query($conn, "SELECT COUNT(*) as total FROM anggota")->fetch_assoc()['total'];
    $buku_dipinjam = mysqli_query($conn, "SELECT COUNT(*) as total FROM peminjaman WHERE status='dipinjam'")->fetch_assoc()['total'];
    ?>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 2rem;">
        <div style="background: #3498db; color: white; padding: 2rem; border-radius: 8px; text-align: center;">
            <h3>Total Buku</h3>
            <p style="font-size: 2rem; margin: 0;"><?php echo $total_buku; ?></p>
        </div>
        <div style="background: #2ecc71; color: white; padding: 2rem; border-radius: 8px; text-align: center;">
            <h3>Total Anggota</h3>
            <p style="font-size: 2rem; margin: 0;"><?php echo $total_anggota; ?></p>
        </div>
        <div style="background: #e74c3c; color: white; padding: 2rem; border-radius: 8px; text-align: center;">
            <h3>Buku Dipinjam</h3>
            <p style="font-size: 2rem; margin: 0;"><?php echo $buku_dipinjam; ?></p>
        </div>
    </div>
</div>

<div class="card">
    <h3>Peminjaman Terbaru</h3>
    <?php
    $peminjaman_terbaru = mysqli_query($conn, 
        "SELECT p.*, b.judul, a.nama 
         FROM peminjaman p 
         JOIN buku b ON p.id_buku = b.id_buku 
         JOIN anggota a ON p.id_anggota = a.id_anggota 
         ORDER BY p.created_at DESC LIMIT 5");
    
    if(mysqli_num_rows($peminjaman_terbaru) > 0) {
        echo '<table>';
        echo '<tr><th>Judul Buku</th><th>Peminjam</th><th>Tanggal Pinjam</th><th>Status</th></tr>';
        while($row = mysqli_fetch_assoc($peminjaman_terbaru)) {
            echo '<tr>';
            echo '<td>'.$row['judul'].'</td>';
            echo '<td>'.$row['nama'].'</td>';
            echo '<td>'.$row['tanggal_pinjam'].'</td>';
            echo '<td>'.ucfirst($row['status']).'</td>';
            echo '</tr>';
        }
        echo '</table>';
    } else {
        echo '<p>Belum ada data peminjaman.</p>';
    }
    ?>
</div>