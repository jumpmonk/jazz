<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/BaseClass.php") ?>
<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/Asset.php") ?>

<?php

class Person extends BaseClass {

    ## class setup

    # constructor
    function __construct($id) {
        $this->getDBData($id);
        return $this;
    }

    # required for db row objs
    function classConfig() {
        $config = array(
            'primary_key_field' => "person_id",
            'db_table' => "person_tbl"
        );
        return $config;
    }

    ## /class setup


    function fullName() {
        return $this->field("first_name") . " " .  $this->field("last_name");
    }

    function getAssets(){
        $db = new DB();
        $sql = "select * from person_asset_tbl where person_id = ?";
        $bind_params = array('i', $this->primaryKey());
        $rows = $db->getRowsWithBindParams($sql, $bind_params);

        $assets = array();
        foreach($rows as $asset) {
            $asset_id = $asset["asset_id"];
            $asset = new Asset($asset_id);
            $assets[] = $asset;
        }

        return $assets;
    }

}


?>
