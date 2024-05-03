<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/BaseClass.php") ?>
<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/Asset.php") ?>
<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/Location.php") ?>
<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/Person.php") ?>
<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/Events.php") ?>

<?php

class Event extends BaseClass {

    ## class setup

    # constructor
    function __construct($id) {
        $this->getDBData($id);
        $this->setEventDetails();
        return $this;
    }

    # required for db row objs
    function classConfig() {
        $config = array(
            'primary_key_field' => "event_id",
            'db_table' => "event_tbl"
        );
        return $config;
    }

    function setEventDetails() {
        $location_id = $this->field("location_id");
        $leader_id = $this->field("leader_id");
        $location = new Location($location_id);        
        $leader = new Person($leader_id);        

        $this->{'location'} = $location;
        $this->{'leader'} = $leader;
    }

    ## /class setup

    function getAssets($event_id) {
        if (! $event_id) { $event_id = $this->primaryKey(); }
        $db = new DB();
        $sql = "select * from asset_tbl where event_id = ?";
        $bind_params = array('i', $event_id);
        $rows = $db->getRowsWithBindParams($sql, $bind_params);
        $assets = array();

        foreach($rows as $row) {
            $asset_id = $row["asset_id"];
            $asset = new Asset($asset_id);
            $assets[] = $asset;
        }

        return $assets;
    }

    function getNotebookAssets() {
        $e_util = new Events();
        $n_util = new Notebooks();
        $notebook_event_ids = $n_util->getNotebookEventIds();
        $notebook_assets = array();

        # note assumes no notebook assets with same date across notebook events
        foreach($notebook_event_ids as &$notebook_event_id) {
            $assets = $e_util->getEventAssetsByDate($notebook_event_id, $this->field('date'));
            if ($assets) {
                return $assets;
            }
        }
    }

}


?>
