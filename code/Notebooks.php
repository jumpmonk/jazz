<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/BaseClass.php") ?>
<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/Event.php") ?>
<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/Asset.php") ?>

<?php

class Notebooks extends BaseClass {

    ## class setup

    ## /class setup

    function getNotebookEventIds() {
        $notebook_event_ids = array(67, 72);
        return $notebook_event_ids;
    }

    function isNotebookEventId($event_id) {
        $notebook_event_ids = $this->getNotebookEventIds();
        if (in_array($event_id, $notebook_event_ids)) {
            return 1;
        } else {
            return 0;
        }
    }

    function getNotebookAssets() {
        $notebook_event_ids = $this->getNotebookEventIds();
        $assets = array();
        foreach ($notebook_event_ids as &$event_id) {
            $event = new Event($event_id);
            $n_assets = $event->getAssets($event_id);
            $assets = array_merge($assets, $n_assets);
        }

        uasort($assets, array('DisplayMethods', 'dateSort'));

        return $assets;
    }

}


?>
