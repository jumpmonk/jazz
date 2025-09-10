<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/DB.php") ?>

<?php

######## insert person test
    $first_name = 'Ben';
    $last_name = 'Green';
    $instrument;
    $notes = 'me';
#   $person_id = insertPerson($first_name, $last_name, $instrument, $notes);

######## insert event test
    $date2 = mktime(0, 0, 0, 4, 10, 1967);
    $datetime_2 = date("Y-m-d", $date2);
    $location_id = 2; # temporary
    $leader_id = 5; # ben green/temporary
    $name;
    $date = $datetime_2;
    $notes;
    $type = "show";
#    $event_id = insertEvent($location_id, $leader_id, $name, $date, $notes, $type);

######## update event test
    $event_id = 6;
    $location_id = 1;
    $leader_id = 5;
    $name = "Test Event";
    $notes;
#    updateEvent($location_id, $leader_id, $name, $notes, $event_id);

######## insert asset test
    $date2 = mktime(0, 0, 0, 4, 10, 1967);
    $datetime_2 = date("Y-m-d", $date2);
    $event_id = 6; # temporary
    $file_name = 'DSC00211.jpg'; 
    $directory_path = 'music/2015/shows/20151115/';
    $large_image_path = 'music/2015/shows/20151115/content/images/large/DSC00211.jpg'; 
    $thumbnail_image_path = 'music/2015/shows/20151115/content/images/thumb/DSC00211.jpg'; 
    $lightroom = 1;
    $title;
    $caption; 
    $author;
    $file_type = 'jpg';
    $date = $datetime_2;
#    $asset_id = insertAsset($event_id, $file_name, $directory_path, $large_image_path, $thumbnail_image_path, $lightroom, $title, $caption, $notes, $author, $file_type, $date);

######## end tests

    function insertPerson($first_name, $last_name, $instrument, $notes) {
        $db = new DB();
        $date_time_now = date("Y-m-d");
        $sql  = "insert into person_tbl ";
        $sql .= "(first_name, last_name, instrument, notes, created_date, modified_date) ";
        $sql .= "values ( ?, ?, ?, ?, ?, ? );";
        $bind_params = array('ssssss', $first_name, $last_name, $instrument, $notes, $date_time_now, $date_time_now);
        $id = $db->insertWithBindParams($sql, $bind_params);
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
        $sql .= "(asset_id, person_id, created_date, modified_date) ";
        $sql .= "values ( ?, ?, ?, ? );";
        $bind_params = array('iiss', $person_id, $asset_id, $date_time_now, $date_time_now);
        $id = $db->insertWithBindParams($sql, $bind_params);
        return $id;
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


# now
#    $datetime_1 = date("Y-m-d");

# for constructing date
#    $date2 = mktime(0, 0, 0, 4, 10, 1967);
#    $datetime_2 = date("Y-m-d", $date2);



?>
