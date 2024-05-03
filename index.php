<?php include $_SERVER['DOCUMENT_ROOT'].'/code/PhotoDB.php' ?>
<?php include $_SERVER['DOCUMENT_ROOT'].'/code/DisplayMethods.php' ?>

<html>
<head>
    <title>jazz.bengreen.net</title>
    <link rel="shortcut icon" href="favicon_4.png">
    <link rel="stylesheet" href="http://jazz.bengreen.net/css/style.css" type="text/css"/>
    <link href='https://fonts.googleapis.com/css?family=Special+Elite' rel='stylesheet' type='text/css'>
    <link href='https://fonts.googleapis.com/css?family=Nunito' rel='stylesheet' type='text/css'>
</head>

<body>


<div class='page'>


<?php

    ###
    # request and session params
    ###

    $events = isset($_GET['events']) ? $_GET['events'] : '';
    $people = isset($_GET['people']) ? $_GET['people'] : '';
    $instruments = isset($_GET['instruments']) ? $_GET['instruments'] : '';
    $instrument = isset($_GET['instrument']) ? $_GET['instrument'] : '';
    $notebook = isset($_GET['notebook']) ? $_GET['notebook'] : '';
    $collections = isset($_GET['collections']) ? $_GET['collections'] : '';
    $edit = isset($_GET['edit']) ? $_GET['edit'] : '';
    $about = isset($_GET['about']) ? $_GET['about'] : '';
    $mode = isset($_GET['mode']) ? $_GET['mode'] : '';
    $id = isset($_GET['id']) ? $_GET['id'] : '';
    $person_id = isset($_GET['person_id']) ? $_GET['person_id'] : '';
    $event_id = isset($_GET['event_id']) ? $_GET['event_id'] : '';
    $collection_id = isset($_GET['collection_id']) ? $_GET['collection_id'] : '';
    $asset_id = isset($_GET['asset_id']) ? $_GET['asset_id'] : '';
    $logged_in = isset($_SESSION['logged_in']) ? $_SESSION['logged_in'] : 0;

    

    ###
    # control
    ###

    $dm = new DisplayMethods();

     ### edit login control


    if ($edit == 'show_login') {
    	$dm->renderLoginForm();	
    } elseif ($edit == 'login') {
        $dm->handleLogin();
    } elseif ($edit == 'logout') {
#        $_SESSION['logged_in'] = 0;
        $logged_in = 0;
    }

     ### edit actions

    if ($logged_in == 1) {
        if ($edit == 'tag_person') {
            $photo_db = new PhotoDB();
            $photo_db->insertPersonAsset($asset_id, $person_id);
        } elseif ($edit == 'delete_tags') {
            $photo_db = new PhotoDB();
            $photo_db->deleteAssetPersons($asset_id);
        } elseif ($edit == 'add_collection_asset') {
            $photo_db = new PhotoDB();
            $photo_db->insertCollectionAsset($collection_id, $asset_id);
        } elseif ($edit == 'delete_collection_asset') {
            $photo_db = new PhotoDB();
            $photo_db->deleteCollectionAsset($collection_id, $asset_id);
        } elseif ($edit == 'untagged_assets') {
            $dm->renderUntaggedAssetThumbnails();
        } elseif ($edit == 'set_display_status') {
            $photo_db = new PhotoDB();
            $photo_db->updateDisplayStatus($asset_id, $display_status);
        }
        
        echo "<a href='?edit=untagged_assets'>untagged assets</a>"; 
    }

     ### top nav 

    echo "
<div class='title'><a href='?'>=</a></div>
<div class='nav'>
    <a href='?'>home</a> | <a href='?events=1'>events</a> | <a href='?people=1'>people</a> | <a href='?instruments=1'>instruments</a> | <a href='?notebook=1'>notebook *</a> | <a href='?collections=1'>collections</a><p>
</div>
    ";

     ### top nav events

    # default hp (no request args)
    if (! ($events || $people || $instruments || $instrument
            || $notebook || $collections || $about || $mode || $person_id || $collection_id) ) {
            $collection_id = 2;
            $collection = new Collection($collection_id);
            $assets = $collection->getAssets();
            $asset_id = $dm->getRandomAsset($assets);
            $mode = 'collection';
            $id = $collection_id;
    }


    ### main control

    ## top nav actions
    if ($events) {
        $dm->renderEventsLinks($mode, $id);
    } elseif ($people) {
        $dm->renderPersonsLinks(0);
    } elseif ($instruments) {
        $dm->renderInstrumentsLinks();
    } elseif ($instrument) {
        $dm->renderInstrumentPersons($instrument);
    } elseif ($collections) {
        $dm->renderCollectionLinks(0);
    } elseif ($notebook == 1) {
        $dm->renderNotebookThumbnails();
    } elseif ($about == 1) {
        $dm->renderAbout();
    } else {
       # default hp should handle this
    }

    ## other actions
    if ($event_id) {
        $dm->renderEventThumbnails($event_id);
    } elseif ($asset_id) {
        $dm->renderLargeImage($asset_id, $mode, $id);
    } elseif ($person_id) {
        $dm->renderPersonThumbnails($person_id);
    } elseif ($collection_id) {
        $dm->renderCollectionThumbnails($collection_id);
    }


    ###
    # render bottom nav
    ###

    if ($logged_in == 1) {
        $login_link = "<a href='?edit=logout'>logout</a>";
    } else {
        $login_link = "<a href='?edit=show_login'>&nbsp;</a>";
    }

    echo "
<div class='copywrite'>
    <a href='?about=1'>&copy; ben green | info</a>
</div>
<div class='title'><a href='?'>=</a></div>

<p><div class='title'>$login_link</div>
    "

?>

</div>

</body>
</html>

