<?php

class Animal {

    private $is_animal = 1;

    function Animal() {
        return $this;
    }

    function isAnimal() {
        return $this->{"is_animal"};
    }

    function type(){
        return "Animal is a " . $this->{"type"};
    }

}
