<?php

class Buku {

    private $conn;
    private $table_name = "buku";

    public $id;
    public $judul;
    public $penulis;
    public $isbn;
    public $status;

    public function __construct($db){
        $this->conn = $db;
    }

    public function read(){
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create(){

        $query = "INSERT INTO " . $this->table_name . "
        (judul, penulis, isbn, status)
        VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($query);

        if($stmt->execute([
            $this->judul,
            $this->penulis,
            $this->isbn,
            $this->status
        ])){
            return true;
        }

        return false;
    }

    public function update(){

        $query = "UPDATE " . $this->table_name . "
        SET judul=?, penulis=?, isbn=?, status=?
        WHERE id=?";

        $stmt = $this->conn->prepare($query);

        if($stmt->execute([
            $this->judul,
            $this->penulis,
            $this->isbn,
            $this->status,
            $this->id
        ])){
            return true;
        }

        return false;
    }

    public function delete(){

        $query = "DELETE FROM " . $this->table_name . " WHERE id=?";

        $stmt = $this->conn->prepare($query);

        if($stmt->execute([$this->id])){
            return true;
        }

        return false;
    }
}
?>