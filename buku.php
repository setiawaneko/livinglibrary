<div class="card">
    <h2>Koleksi Buku</h2>
    
    <?php
    if(isset($_GET['hapus'])) {
        $id_buku = $_GET['hapus'];
        mysqli_query($conn, "DELETE FROM buku WHERE id_buku = '$id_buku'");
        echo '<div class="success">Buku berhasil dihapus!</div>';
    }
    ?>
    
    <table>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Penerbit</th>
            <th>Tahun</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php
        $buku = mysqli_query($conn, "SELECT * FROM buku ORDER BY judul");
        $no = 1;
        while($row = mysqli_fetch_assoc($buku)) {
            echo '<tr>';
            echo '<td>'.$no++.'</td>';
            echo '<td>'.$row['judul'].'</td>';
            echo '<td>'.$row['penulis'].'</td>';
            echo '<td>'.$row['penerbit'].'</td>';
            echo '<td>'.$row['tahun_terbit'].'</td>';
            echo '<td>'.$row['stok'].'</td>';
            echo '<td>
                    <a href="index.php?page=tambah_buku&edit='.$row['id_buku'].'">Edit</a> | 
                    <a href="index.php?page=buku&hapus='.$row['id_buku'].'" onclick="return confirm(\'Yakin hapus?\')">Hapus</a>
                  </td>';
            echo '</tr>';
        }
        ?>
    </table>
</div>