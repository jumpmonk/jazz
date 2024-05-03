<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/BaseClass.php") ?>
<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/Person.php") ?>

<?php

class Persons extends BaseClass {

    ## class setup

    ## /class setup

    function getPersons() {
        $db = new DB();
        $sql = "select person_id from person_tbl";
        $bind_params = array();
#        $rows = $db->getRowsWithBindParams($sql, $bind_params);
        $rows = $db->getRowsBySql($sql);

        $persons = array();
        foreach($rows as $row) {
            $person_id = $row["person_id"];
            $person = new Person($person_id);
            $persons[] = $person;
        }

        return $persons;
    }

    function getInstrumentPersons($instrument) {
        $db = new DB();
        $sql = "SELECT * FROM person_tbl WHERE instrument LIKE '%$instrument%'";
        $rows = $db->getRowsBySql($sql);

        $persons = array();
        foreach($rows as $row) {
            $person_id = $row["person_id"];
            $person = new Person($person_id);
            $persons[] = $person;
        }

        return $persons;
    }

}


?>
