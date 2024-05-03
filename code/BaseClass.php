<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/DB.php") ?>

<?php

class BaseClass {

    function field($field_name) {
        return $this->{"data"}[$field_name];
    }

    function primaryKey() {
        $config = $this->classConfig();
        $primary_key_field = $config["primary_key_field"];
        return $this->field("$primary_key_field");
    }

    function getDBData($id) {
        $db = new DB();
        $config = $this->classConfig();
        $data = $db->getRowByID($config["db_table"], $config["primary_key_field"], $id);        
        $this->{"data"} = $data;
        return $this;
    }

}

?>
