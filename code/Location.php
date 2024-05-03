<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/BaseClass.php") ?>

<?php

class Location extends BaseClass {

    ## class setup

    # constructor
    function __construct($id) {
        $this->getDBData($id);
        return $this;
    }

    # required for db row objs
    function classConfig() {
        $config = array(
            'primary_key_field' => "location_id",
            'db_table' => "location_tbl"
        );
        return $config;
    }

    ## /class setup

}


?>
