<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/BaseClass.php") ?>

<?php

class Asset extends BaseClass {

    ## class setup

    # constructor
    function __construct($id) {
        $this->getDBData($id);
        return $this;
    }

    # required for db row objs
    function classConfig() {
        $config = array(
            'primary_key_field' => "asset_id",
            'db_table' => "asset_tbl"
        );
        return $config;
    }

    ## /class setup

    function getPersons(){
        $db = new DB();
        $sql = "select * from person_asset_tbl where asset_id = ?";
        $bind_params = array('i', $this->primaryKey());
        $rows = $db->getRowsWithBindParams($sql, $bind_params);

        $persons = array();
        foreach($rows as $person) {
            $person_id = $person["person_id"];
            $person = new Person($person_id);
            $persons[] = $person;
        }

        return $persons;
    }

    function displayStatus() {
        return $this->field('display_status');
    }

    function displayable() {
        $displayable = ($this->displayStatus() > 0 || (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] == 1));
        return $displayable;
    }

}


?>
