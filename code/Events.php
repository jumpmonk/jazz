<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/BaseClass.php") ?>
<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/Event.php") ?>
<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/Asset.php") ?>

<?php

class Events extends BaseClass {

    ## class setup

    ## /class setup

    function getEvents() {
        $db = new DB();
        $sql = "select event_id from event_tbl";
        $bind_params = array();
#        $rows = $db->getRowsWithBindParams($sql, $bind_params);
        $rows = $db->getRowsBySql($sql);

        $events = array();
        foreach($rows as $row) {
            $event_id = $row["event_id"];
            $event = new Event($event_id);
            $events[] = $event;
        }

        return $events;
    }

    function getEventsByLocation($id) {
        $db = new DB();
        $sql = "select event_id from event_tbl where location_id = ?";
        $bind_params = array('i', $id);
        $rows = $db->getRowsWithBindParams($sql, $bind_params);

        $events = array();
        foreach($rows as $row) {
            $event_id = $row["event_id"];
            $event = new Event($event_id);
            $events[] = $event;
        }

        return $events;
    }

    function getEventsByLeader($id) {
        $db = new DB();
        $sql = "select event_id from event_tbl where leader_id = ?";
        $bind_params = array('i', $id);
        $rows = $db->getRowsWithBindParams($sql, $bind_params);

        $events = array();
        foreach($rows as $row) {
            $event_id = $row["event_id"];
            $event = new Event($event_id);
            $events[] = $event;
        }

        return $events;
    }

    function getLeaders() {
        $db = new DB();
        $sql = "select distinct(leader_id) from event_tbl";
        $bind_params = array();
#        $rows = $db->getRowsWithBindParams($sql, $bind_params);
        $rows = $db->getRowsBySql($sql);

        $persons = array();
        foreach($rows as $row) {
            $person_id = $row["leader_id"];
            $person = new Person($person_id);
            $persons[] = $person;
        }

        return $persons;
    }

    function getEventAssetsByDate($event_id, $date) {
        $db = new DB();
        $sql = "select asset_id from asset_tbl where event_id = ? and date = ?";
        $bind_params = array('is', $event_id, $date);
        $rows = $db->getRowsWithBindParams($sql, $bind_params);

        $assets = array();
        foreach($rows as $row) {
            $asset_id = $row["asset_id"];
            $asset = new Asset($asset_id);
            $assets[] = $asset;
        }

        return $assets;
    }

    function getEventByDate($date) {
        $db = new DB();
        $sql = "select event_id from event_tbl where date = ?";
        $bind_params = array('s', $date);
        $row = $db->getRowWithBindParams($sql, $bind_params);

        $event;

        if ($row) {
            $event_id = $row["event_id"];
            $event = new Event($event_id);
        }

        return $event;
    }

}


?>
