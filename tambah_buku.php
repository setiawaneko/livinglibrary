<div class="card">
    <h2><?php echo isset($_GET['edit']) ? 'Edit Buku' : 'Tambah Buku Baru'; ?></h2>
    
    <?php
    if(isset($_POST['simpan'])) {
        $judul = $_POST['judul'];
        $penulis = $_POST['penulis'];
        $penerbit = $_POST['penerbit'];
        $tahun_terbit = $_POST['tahun_terbit'];
        $isbn = $_POST['isbn'];
        $stok = $_POST['stok'];
        
        if(isset($_GET['edit'])) {
            $id_buku = $_GET['edit'];
            mysqli_query($conn, "UPDATE buku SET 
                judul='$judul', penulis='$penulis', penerbit='$penerbit', 
                tahun_terbit='$tahun_terbit', isbn='$isbn', stok='$stok' 
                WHERE id_buku='$id_buku'");
            echo '<div class="success">Buku berhasil diupdate!</div>';
        } else {
            mysqli_query($conn, "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, isbn, stok) 
                VALUES ('$judul', '$penulis', '$penerbit', '$tahun_terbit', '$isbn', '$stok')");
            echo '<div class="success">Buku berhasil ditambahkan!</div>';
        }
    }
    
    $buku = null;
    if(isset($_GET['edit'])) {
        $id_buku = $_GET['edit'];
        $buku = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku='$id_buku'")->fetch_assoc();
    }
    ?>
    
    <form method="POST">
        <div class="form-group">
            <label>Judul Buku</label>
            <input type="text" name="judul" value="<?php echo $buku ? $buku['judul'] : ''; ?>" required>
        </div>
        
        <div class="form-group">
            <label>Penulis</label>
            <input type="text" name="penulis" value="<?php echo $buku ? $buku['penulis'] : ''; ?>" required>
        </div>
        
        <div class="form-group">
            <label>Penerbit</label>
            <input type="text" name="penerbit" value="<?php echo $buku ? $buku['penerbit'] : ''; ?>">
        </div>
        
        <div class="form-group">
            <label>Tahun Terbit</label>
            <input type="number" name="tahun_terbit" value="<?php echo $buku ? $buku['tahun_terbit'] : ''; ?>">
        </div>
        
        <div class="form-group">
            <label>ISBN</label>
            <input type="text" name="isbn" value="<?php echo $buku ? $buku['isbn'] : ''; ?>">
        </div>
        
        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" value="<?php echo $buku ? $buku['stok'] : '0'; ?>" required>
        </div>
        
        <button type="submit" name="simpan">Simpan Buku</button>
    </form>
</div>