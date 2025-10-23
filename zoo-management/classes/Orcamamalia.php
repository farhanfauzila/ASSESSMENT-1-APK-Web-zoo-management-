<?php
require_once 'Mamalia.php';

class Orcamamalia extends Mamalia {
    private $waterType;
    private $maxDepth;

    public function __construct($id, $nama, $habitat, $waterType, $maxDepth) {
        parent::__construct($id, $nama, $habitat);
        $this->waterType = $waterType;
        $this->maxDepth = $maxDepth;
    }

    public function getWaterType() {
        return $this->waterType;
    }

    public function setWaterType($waterType) {
        $this->waterType = $waterType;
    }

    public function getMaxDepth() {
        return $this->maxDepth;
    }

    public function setMaxDepth($maxDepth) {
        $this->maxDepth = $maxDepth;
    }

    public function displayInfo() {
        echo "Paus Orca → ID: {$this->getId()}, Nama: {$this->getNama()}, "
           . "Habitat: {$this->getHabitat()}, Jenis Perairan: {$this->waterType}, "
           . "Kedalaman Maks: {$this->maxDepth} meter<br>";
    }
}
?>
