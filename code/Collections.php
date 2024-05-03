<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/BaseClass.php") ?>
<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/Collection.php") ?>

<?php

class Collections extends BaseClass {

    ## class setup

    ## /class setup

    function getCollections() {
        $db = new DB();
        $sql = "select collection_id from collection_tbl";
        $bind_params = array();
#        $rows = $db->getRowsWithBindParams($sql, $bind_params);
        $rows = $db->getRowsBySql($sql);

        $collections = array();
        foreach($rows as $row) {
            $collection_id = $row["collection_id"];
            $collection = new Collection($collection_id);
            $collections[] = $collection;
        }

        return $collections;
    }

}


?>
