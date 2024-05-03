<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/Animal.php") ?>

<?php

class Dog extends Animal {

    public $type = "Canine";

    function Dog() {
        return $this;
    }
}

?>
