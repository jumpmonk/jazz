<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/DB.php") ?>

<?php

class PhotoDB {


    function insertPerson($first_name, $last_name, $instrument, $notes) {
        $db = new DB();
        $date_time_now = date("Y-m-d");
        $sql  = "insert into person_tbl ";
        $sql .= "(first_name, last_name, instrument, notes, created_date, modified_date) ";
        $sql .= "values ( ?, ?, ?, ?, ?, ? );";
        $bind_params = array('ssssss', $first_name, $last_name, $instrument, $notes, $date_time_now, $date_time_now);
        $id = $db->insertWithBindParams($sql, $bind_params);
        echo "ID: $id";
        return $id;
    }

    function insertEvent($location_id, $leader_id, $name, $date, $notes, $type) {
        $db = new DB();
        $date_time_now = date("Y-m-d");
        $sql  = "insert into event_tbl ";
        $sql .= "(location_id, leader_id, name, date, notes, type, created_date, modified_date) ";
        $sql .= "values ( ?, ?, ?, ?, ?, ?, ?, ? );";
        $bind_params = array('iissssss', $location_id, $leader_id, $name, $date, $notes, $type, $date_time_now, $date_time_now);
        $id = $db->insertWithBindParams($sql, $bind_params);
        return $id;
    }

    function updateEvent($location_id, $leader_id, $name, $notes, $event_id) {
        $db = new DB();
        $date_time_now = date("Y-m-d");
        $sql  = "update event_tbl ";
        $sql .= "set location_id = ?, leader_id = ?, name = ?, notes = ?, modified_date = ? ";
        $sql .= "where event_id = ?;";
        $bind_params = array('iisssi', $location_id, $leader_id, $name, $notes, $date_time_now, $event_id);
        $db->updateWithBindParams($sql, $bind_params);
    }

    function insertPersonAsset($asset_id, $person_id) {
        $db = new DB();
        $date_time_now = date("Y-m-d");
        $sql  = "insert into person_asset_tbl ";
        $sql .= "(asset_id, person_id, notes, created_date, modified_date) ";
        $sql .= "values ( ?, ?, ?, ?, ? );";
        $bind_params = array('iisss', $asset_id, $person_id, $notes, $date_time_now, $date_time_now);
        $id = $db->insertWithBindParams($sql, $bind_params);
        return $id;
    }

    function deleteAssetPersons($asset_id) {
        $db = new DB();
        $sql  = "delete from person_asset_tbl where asset_id = ? ";
        $bind_params = array('i', $asset_id);
        $id = $db->deleteWithBindParams($sql, $bind_params);
    }

    function updateDisplayStatus($asset_id, $display_status) {
        $db = new DB();
        $date_time_now = date("Y-m-d");
        $sql  = "update asset_tbl ";
        $sql .= "set display_status = ?, modified_date = ? ";
        $sql .= "where asset_id = ?;";
        $bind_params = array('isi', $display_status, $date_time_now, $asset_id);
        $db->updateWithBindParams($sql, $bind_params);
    }

    function insertCollection($name, $visibility, $type ) {
        $db = new DB();
        $date_time_now = date("Y-m-d");
        $type = 'collection';
        $sql  = "insert into collection_tbl ";
        $sql .= "(name, visibility, type, date, created_date, modified_date) ";
        $sql .= "values ( ?, ?, ?, ?, ?, ? );";
        $bind_params = array('ssssss', $name, $visibility, $type, $date, $date_time_now, $date_time_now);
        $id = $db->insertWithBindParams($sql, $bind_params);
        echo "ID: $id";
        return $id;
    }

    function insertCollectionAsset($collection_id, $asset_id, $sequence, $stars) {
        $db = new DB();
        $date_time_now = date("Y-m-d");
        $sql  = "insert into collection_asset_tbl ";
        $sql .= "(collection_id, asset_id, sequence, stars, created_date, modified_date) ";
        $sql .= "values ( ?, ?, ?, ?, ?, ? );";
        $bind_params = array('iiiiss', $collection_id, $asset_id, $sequence, $stars, $date_time_now, $date_time_now);
        $id = $db->insertWithBindParams($sql, $bind_params);
        return $id;
    }

    function deleteCollectionAsset($collection_id, $asset_id) {
        $db = new DB();
        $sql  = "delete from collection_asset_tbl where collection_id = ? and asset_id = ? ";
        $bind_params = array('ii', $collection_id, $asset_id);
        $id = $db->deleteWithBindParams($sql, $bind_params);
    }

    function insertAsset($event_id, $file_name, $directory_path, $large_image_path, $thumbnail_image_path, $lightroom,
            $title, $caption, $notes, $author, $file_type, $date) {
        $db = new DB();
        $date_time_now = date("Y-m-d");
        $sql  = "insert into asset_tbl ";
        $sql .= "(event_id, file_name, directory_path, large_image_path, thumbnail_image_path, lightroom, title, caption, notes, author, file_type, date, created_date, modified_date) ";
        $sql .= "values ( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? );";
        $bind_params = array('issssissssssss', $event_id, $file_name, $directory_path, $large_image_path,
             $thumbnail_image_path, $lightroom, $title, $caption, $notes, $author, $file_type, $date, $date_time_now, $date_time_now);
        $id = $db->insertWithBindParams($sql, $bind_params);
        return $id;
    }

    function getUntaggedAssets() {
        $db = new DB();
        $sql = "select asset_id from asset_tbl where asset_id not ";
        $sql .= "in ( select asset_id from person_asset_tbl)";
        $rows = $db->getRowsBySql($sql);
        return $rows;
    }

}

?>
