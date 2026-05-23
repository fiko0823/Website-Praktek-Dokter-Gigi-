<?php
include 'koneksi.php';

if(isset($_POST['submit'])){
    $category_id = $_POST['category_id'];
    $label       = mysqli_real_escape_string($conn, $_POST['label']);
    $title       = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    $nama_file = $_FILES['foto']['name'];
    $tmp_file  = $_FILES['foto']['tmp_name'];
    $path      = "uploads/" . $nama_file;

    if(!is_dir("uploads")) mkdir("uploads");

    if(move_uploaded_file($tmp_file, $path)){
        $query = "INSERT INTO tips_items (category_id, title, description, label, image_path) 
                  VALUES ('$category_id', '$title', '$description', '$label', '$nama_file')";
        if(mysqli_query($conn, $query)){
            echo "<script>alert('Data Tips berhasil ditambah!'); window.location.href='admin.php?view=tips';</script>";
        }
    }
}
?>