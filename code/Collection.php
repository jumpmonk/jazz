<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/BaseClass.php") ?>
<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/Asset.php") ?>

<?php

class Collection extends BaseClass {

    ## class setup

    # constructor
    function __construct($id) {
        $this->getDBData($id);
        return $this;
    }

    # required for db row objs
    function classConfig() {
        $config = array(
            'primary_key_field' => "collection_id",
            'db_table' => "collection_tbl"
        );
        return $config;
    }

    ## /class setup


    function getAssets(){
        $db = new DB();
        $sql = "select * from collection_asset_tbl where collection_id = ?";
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
