<?php
class Animal {
    private $id;
    private $nama;

    public function __construct($id, $nama) {
        $this->id = $id;
        $this->nama = $nama;
    }

    public function getId() {
        return $this->id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function getNama() {
        return $this->nama;
    }

    public function setNama($nama) {
        $this->nama = $nama;
    }

    public function displayInfo() {
        echo "ID: {$this->id}, Nama Hewan: {$this->nama}<br>";
    }
}
?>
