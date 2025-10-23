<?php
require_once 'Animal.php';

class Mamalia extends Animal {
    private $habitat;

    public function __construct($id, $nama, $habitat) {
        parent::__construct($id, $nama);
        $this->habitat = $habitat;
    }

    public function getHabitat() {
        return $this->habitat;
    }

    public function setHabitat($habitat) {
        $this->habitat = $habitat;
    }

    public function displayInfo() {
        echo "Mamalia → ID: {$this->getId()}, Nama: {$this->getNama()}, Habitat: {$this->habitat}<br>";
    }
}
?>
