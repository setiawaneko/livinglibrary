<?php
include 'config.php';
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Perpustakaan Digital</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        header {
            background-color: #2c3e50;
            color: white;
            padding: 1rem;
            margin-bottom: 2rem;
        }
        nav {
            background-color: #34495e;
            padding: 1rem;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin-right: 1rem;
            padding: 0.5rem 1rem;
            border-radius: 4px;
        }
        nav a:hover {
            background-color: #2c3e50;
        }
        .card {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }
        input, select, textarea {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            background-color: #3498db;
            color: white;
            padding: 0.7rem 1.5rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #2980b9;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1>📚 Perpustakaan Digital</h1>
        </div>
    </header>
    
    <nav>
        <div class="container">
            <a href="index.php?page=dashboard">Dashboard</a>
            <a href="index.php?page=buku">Koleksi Buku</a>
            <a href="index.php?page=tambah_buku">Tambah Buku</a>
            <a href="index.php?page=peminjaman">Peminjaman</a>
            <a href="index.php?page=pengembalian">Pengembalian</a>
            <a href="index.php?page=anggota">Data Anggota</a>
        </div>
    </nav>

    <div class="container">
        <?php
        $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
        
        switch($page) {
            case 'dashboard':
                include 'dashboard.php';
                break;
            case 'buku':
                include 'buku.php';
                break;
            case 'tambah_buku':
                include 'tambah_buku.php';
                break;
            case 'peminjaman':
                include 'peminjaman.php';
                break;
            case 'pengembalian':
                include 'pengembalian.php';
                break;
            case 'anggota':
                include 'anggota.php';
                break;
            default:
                include 'dashboard.php';
        }
        ?>
    </div>
</body>
</html>