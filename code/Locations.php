<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/BaseClass.php") ?>
<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/Location.php") ?>

<?php

class Locations extends BaseClass {

    ## class setup

    ## /class setup

    function getLocations() {
        $db = new DB();
        $sql = "select location_id from location_tbl";
        $bind_params = array();
#        $rows = $db->getRowsWithBindParams($sql, $bind_params);
        $rows = $db->getRowsBySql($sql);

        $locations = array();
        foreach($rows as $row) {
            $location_id = $row["location_id"];
            $location = new Location($location_id);
            $locations[] = $location;
        }

        return $locations;
    }

}


?>
