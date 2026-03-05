<?php

header("Content-Type: application/json");

include_once '../config/Database.php';
include_once '../models/Buku.php';

$database = new Database();
$db = $database->getConnection();

$buku = new Buku($db);

$data = json_decode(file_get_contents("php://input"));

$buku->judul = $data->judul;
$buku->penulis = $data->penulis;
$buku->isbn = $data->isbn;
$buku->status = $data->status;

if($buku->create()){
    echo json_encode(["message"=>"Buku berhasil ditambahkan"]);
}else{
    echo json_encode(["message"=>"Gagal"]);
}
?>