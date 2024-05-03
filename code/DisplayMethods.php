<?php require_once $_SERVER['DOCUMENT_ROOT'].'/code/Person.php' ?>
<?php require_once $_SERVER['DOCUMENT_ROOT'].'/code/Persons.php' ?>
<?php require_once $_SERVER['DOCUMENT_ROOT'].'/code/Event.php' ?>
<?php require_once $_SERVER['DOCUMENT_ROOT'].'/code/Events.php' ?>
<?php require_once $_SERVER['DOCUMENT_ROOT'].'/code/Collection.php' ?>
<?php require_once $_SERVER['DOCUMENT_ROOT'].'/code/Collections.php' ?>
<?php require_once $_SERVER['DOCUMENT_ROOT'].'/code/Locations.php' ?>
<?php require_once $_SERVER['DOCUMENT_ROOT'].'/code/PhotoDB.php' ?>
<?php require_once $_SERVER['DOCUMENT_ROOT'].'/code/Notebooks.php' ?>

<?php

class DisplayMethods {

    ###
    # login subs
    ###

    function assetPathRoot() {
        return 'https://s3.us-east-2.amazonaws.com/photo.';
    }

    function renderLoginForm() {
        echo "
        <table width='100%' height='100%' >
            <tr><td align='center' valign='top'>
        <table>
        <form method=post action='?edit=login' name='login'>
            <tr>
                <td>user:</td>
                <td><input type='input' name='user'></td>
            </tr>
            <tr>
                <td>password:</td>
                <td><input type='password' name='password'></td>
            </tr>
            <tr>
                <td></td>
                <td><input type='submit' value='submit'></td>
            </tr>
        </form>
        </table>
        </td></tr></table>
        ";
    }

    function handleLogin() {
        $user = 'editor';
        $password = '[redacted]';

    	if ($_POST['user'] == $user && $_POST['password'] == $password) {
    		$_SESSION['logged_in'] = 1;
    	} else {
    		$_SESSION['logged_in'] = 0;
    	}
    }

    ###
    # randomizer subs
    ###

    function getRandomAssetById($asset_list) {
        $rand_key = array_rand($asset_list, 1);
        return $asset_list[$rand_key];
    }

    function getRandomAsset($assets) {
        $rand_key = array_rand($assets, 1);
        $asset = $assets[$rand_key];
        return $asset->primaryKey();
    }

    ###
    # collection subs
    ###

    function renderCollectionLinks($mode) {
        $c_util = new Collections();
        $collections = $c_util->getCollections();
#        uasort($persons, array('DisplayMethods', 'sortPerson'));

        echo "<div class='section_head'>collections</div>";

        foreach($collections as $collection) {
            $visibility = $collection->field('visibility');
            if ($visibility == 'private' && (isset($_SESSION['logged_in']) &&$_SESSION['logged_in'] != 1)) {
                 continue;
            }
            $this->renderCollectionLink($collection, $mode);
        }
    }

    function renderCollectionLink($collection, $mode) {
        $collection_id = $collection->primaryKey();
        $name = $collection->field('name');
        if ($mode == 'option') {
            echo "<option value='$collection_id'>$name</option>";
        } else {
            echo "<a href='?collection_id=$collection_id'>$name</a><p>";
        }
    }

    function renderCollectionThumbnails($collection_id) {
        $collection = new Collection($collection_id);
        $assets = $collection->getAssets();
        $name = $collection->field('name');

        echo "<div class='section_head'>collection: $name</div>";

        foreach($assets as $asset) {
            $this->renderThumbnail($asset, 'collection', $collection_id, 0);
        }
    }

    ###
    # person subs
    ###

    function renderPersonsLinks($mode) {
        $p_util = new Persons();
        $persons = $p_util->getPersons();
        uasort($persons, array('DisplayMethods', 'sortPerson'));

        echo "<div class='section_head'>people</div>";

        foreach($persons as $person) {
            $this->renderPersonLink($person, $mode);
        }
    }

    static function sortPerson ($a, $b) {
        $a_full_name = $a->fullName();
        $b_full_name = $b->fullName();
        if ($a_full_name == $b_full_name) {
            return 0;
        }
        return ($a_full_name < $b_full_name) ? -1 : 1;
    }

    function renderPersonLink($person, $mode) {
        $person_id = $person->primaryKey();
        $full_name = $person->fullName();
        if ($mode == 'option') {
            echo "<option value='$person_id'>$full_name</option>";
        } else {
            echo "<a href='?person_id=$person_id'>$full_name</a><p>";
        }
    }

    function renderPersonThumbnails($person_id) {
        $person = new Person($person_id);
        $assets = $person->getAssets();
        $full_name = $person->fullName();

        echo "<div class='section_head'>$full_name</div>";

        foreach($assets as $asset) {
            $this->renderThumbnail($asset, 'person', $person_id, 0);
        }
    }

    function renderUntaggedAssetThumbnails() {
        $photo_db = new PhotoDB();
        $rows = $photo_db->getUntaggedAssets();

        echo "untagged assets<p>";

        foreach($rows as $row) {
            $asset_id = $row[1]['asset_id'];
            $asset = new Asset($asset_id);
            $this->renderThumbnail($asset, 'person', $person_id);
        }
    }

    ###
    # event subs
    ###

    function renderEventsLinks($mode, $id) {


        echo "<div class='section_head'>events</div>";
        echo "<div class='nav'><a href='?events=1&mode=date'>date</a> | <a href='?events=1&mode=venue'>venue</a> | <a href='?events=1&mode=leader'>leader</a></div><p>";

        $list_events = 1;
        if ($mode == 'venue') {
            $l_util = new Locations();
            $locations = $l_util->getLocations();
            uasort($locations, array('DisplayMethods', 'nameSort'));

            if ($id) {
                $e_util = new Events();
                $events = $e_util->getEventsByLocation($id);
                $location = new Location($id);
                echo $location->field("name") . "<p>";
            } else {
                $list_events = 0;
                foreach($locations as $location) {
                    $location_name = $location->field("name");
                    $location_id = $location->primaryKey();
                    if ($location_id == 2 || $location_id == 6) {
                     continue;
                    }
                
                    echo "<a href='?events=1&mode=venue&id=$location_id'>$location_name</a><p/>";
                }
            }
        } elseif ($mode == 'leader') {
            $e_util = new Events();
            $persons = $e_util->getLeaders();
            uasort($persons, array('DisplayMethods', 'fullNameSort'));

            if ($id) {
                $e_util = new Events();
                $events = $e_util->getEventsByLeader($id);
                $person = new Person($id);
                echo $person->fullName() . "<p>";
            } else {
                $list_events = 0;
                foreach($persons as $person) {
                    $full_name = $person->fullName();
                    $person_id = $person->primaryKey();
                    if ($person_id == 5) {
                     continue;
                    }
                
                    echo "<a href='?events=1&mode=leader&id=$person_id'>$full_name</a><p/>";
                }
            }
        }


        if ($list_events) {
            if (!isset($events) || ! $events) {
                $e_util = new Events();
                $events = $e_util->getEvents();
            }

            uasort($events, array('DisplayMethods', 'dateSort'));
            foreach($events as $event) {
                $type = $event->field("type");
                if ($type == 'music show') {
                    $this->renderEventName($event, 0);
                }
            }
        }
    }

    static function dateSort ($a, $b) {
        $a_date = $a->field("date");
        $b_date = $b->field("date");
        if ($a_date == $b_date) {
            return 0;
        }
        return ($a_date > $b_date) ? -1 : 1;
    }

    static function nameSort ($a, $b) {
        $a_name = $a->field("name");
        $b_name = $b->field("name");
        if ($a_name == $b_name) {
            return 0;
        }
        return ($a_name > $b_name) ? 1 : -1;
    }
    static function fullNameSort ($a, $b) {
        $a_name = $a->fullName();
        $b_name = $b->fullName();
        if ($a_name == $b_name) {
            return 0;
        }
        return ($a_name > $b_name) ? 1 : -1;
    }

    function renderEventName($event, $no_link) {
        $event_id = $event->primaryKey();


        if (! $no_link) {
            echo "<a href='?event_id=$event_id'>";
        }
        echo $event->field("date") . " ";
        echo $event->field("name") . " at ";
        echo $event->{"location"}->field("name");
    
        if ($event->getNotebookAssets()) {
            echo " *";
        }

        if (! $no_link) {
            echo "</a>";
        }
        echo "<br>";
    }

    function renderEventNameByAsset($event, $asset, $no_link) {
        $event_id = $event->primaryKey();
        if (! $no_link) {
            echo "<a href='?event_id=$event_id'>";
        }
        echo $asset->field("date") . " ";
        echo $event->field("name") . " at ";
        echo $event->{"location"}->field("name");
        if (! $no_link) {
            echo "</a>";
        }
        echo "<br>";
    }

    function renderEventThumbnails($event_id) {
        $event = new Event($event_id);
        $assets = $event->getAssets($event_id);

        $n_util = new Notebooks();
        if ($n_util->isNotebookEventId($event_id)) {
            $this->renderNotebookThumbnails();
        } else {

#           echo "<div class='section_head'>";
            $this->renderEventName($event, 1);
#          echo "</div>";

            foreach($assets as $asset) {
                $this->renderThumbnail($asset, "event", $event_id, 0);
            }
        }

        # notebook links
        $notebook_assets =  $event->getNotebookAssets();

        $notebook_event_id = isset($_GET['notebook_event_id']) ? $_GET['notebook_event_id'] : '';

        $num_notebook_assets = count($notebook_assets);

        $count = 0;
        foreach($notebook_assets as $asset) {
            $count ++;
            if (! $asset->displayable()) { continue; }
            $notebook_asset_id = $asset->primaryKey();
            $date = $asset->field('date');
            echo "<p/>";
            echo "<a href='?asset_id=$notebook_asset_id&mode=event&id=$notebook_event_id'>view notebook";
            if ($num_notebook_assets > 1) {
                echo " page $count</a>";
            } else {
                echo "</a>";
            }
            echo "<br/>";
        }
        # / notebook links

    }


    ###
    # notebook subs
    ###

    function renderNotebookThumbnails() {

        echo "<div class='section_head'>";
        echo "Judy's Notebook";
        echo "</div>";

        $n_util = new Notebooks();
        $assets = $n_util->getNotebookAssets();

        foreach($assets as $asset) {
            $event_id = $asset->field('event_id');
            $date = $asset->field('date');

            # add * here if date has photos. something like:
            # if ($event->getNotebookAssets()) { echo " *"; }

            $this->renderThumbnail($asset, "event", $event_id, $date);
        }
    }


    ###
    # image subs
    ###

    function renderThumbnail($asset, $mode, $id, $date) {
        if (! $asset->displayable()) { return; }
        $asset_id = $asset->primaryKey();
        $thumbnail_image_path = $asset->field("thumbnail_image_path");
        $asset_path_root = $this->assetPathRoot();
        echo '<div class="thumbnail">';
        if ($date) { echo "$date<br>"; }
        echo "<a href=?asset_id=$asset_id&mode=$mode&id=$id>";
        echo "<img src=$asset_path_root$thumbnail_image_path>";
        echo "</a>";
        echo "</div>";
    }

    function renderLargeImage($asset_id, $mode, $id) {

        switch ($mode) {
            case 'event':
                $id_field = 'event_id';
                $event = new Event($id);
                $n_util = new Notebooks();
                if ($n_util->isNotebookEventId($id)) {
                    $assets = $n_util->getNotebookAssets();
                } else {
                    $assets = $event->getAssets(0);
                }
                break;
            case 'collection':
                $id_field = 'collection_id';
                $collection = new Collection($id);
                $assets = $collection->getAssets();
                break;
            case 'person':
                $id_field = 'person_id';
                $person = new Person($id);
                $assets = $person->getAssets();
                break;
        }

        if ($assets) {
            $found = 0;
            foreach ($assets as &$tmp_asset) {
                $tmp_asset_id = $tmp_asset->primaryKey();
                if ($tmp_asset_id == $asset_id) {
                    $found = 1;
                } elseif (! $found) {
                    $prev_asset_id = $tmp_asset_id;
                } else {
                    $next_asset_id = $tmp_asset_id; 
                    break;
                }
            }
        }

        $asset = new Asset($asset_id);
        $event_id = $asset->field("event_id");
        $event = new Event($event_id);
        $large_image_path = $asset->field("large_image_path");
        $file_type  = $asset->field('file_type');

        $asset_path_root = $this->assetPathRoot();

        if ($file_type == 'm4v') {
            echo '<div class="main_image">';
            echo "<video controls src=$asset_path_root$large_image_path></video>";
            echo "</div><br/>";
        } else {
            echo '<div class="main_image">';
            echo "<a href='?$id_field=$id'>";
            echo "<img src=$asset_path_root$large_image_path>";
            echo "</a>";
            echo "</div><br/>";
        }

        $this->renderAssetPersons($asset);

        $n_util = new Notebooks();
        $notebook_event_ids = $n_util->getNotebookEventIds();
        if (in_array($event_id, $notebook_event_ids)) {

            # photo event link
            $e_util = new Events();
            $photo_event = $e_util->getEventByDate($asset->field('date'));
            if ($photo_event) {
                $photo_event_id = $photo_event->primaryKey();
                echo "<a href='?event_id=$photo_event_id'>view photos</a>";
                echo "<p/>";
            }
            # / photo event link

            $this->renderEventNameByAsset($event, $asset,0);
        } else {
            $this->renderEventName($event, 0);
        }

        if ($mode == 'collection') {
            $collection = new Collection($id);
            $collection_name = $collection->field('name');
            echo "<a href='?collection_id=$id'>collection: $collection_name</a><br>";
        }

        # render asset_id
        echo "asset id: $asset_id<br>";

        # render arrows
        $query_string = $_SERVER['QUERY_STRING'];
        if (preg_match('/asset_id=\d*/', $query_string) ) {           
            echo "<div class='arrows'>";
            if (isset($prev_asset_id)) {
                $prev_query_string = preg_replace('/asset_id=\d*/', "asset_id=$prev_asset_id", $query_string);
                echo "<a href='?$prev_query_string'>&#8637;</a>&nbsp;&nbsp;&nbsp;";
            } 
            if (isset($next_asset_id)) {
                $next_query_string = preg_replace('/asset_id=\d*/', "asset_id=$next_asset_id", $query_string);
                echo "<a href='?$next_query_string'>&#8641;</a>";
            }
            echo "</div>";
        }
        # /render arrows
        
        if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] == 1) {
            $this->renderAssetPersonSelector($asset);
            $this->renderCollectionSelector($asset);
            $this->renderDisplayableSelector($asset);
        }
        
    }

    function renderAssetPersons($asset) {
        $persons = $asset->getPersons();

        $i = 0;
        $num_persons =  count($persons);

        foreach($persons as $person) {
            $i++;
            $person_id = $person->primaryKey();
            $full_name = $person->fullName();
            echo "<a href=?person_id=$person_id>";
            echo "$full_name";
            echo "</a>";
            if ($i < $num_persons) {
                echo " & ";
            }
        }

        echo "<br/>";
    }

    ###
    # admin subs
    ###

    function renderAssetPersonSelector($asset) {
        $asset_id = $asset->primaryKey();
        $mode = $_REQUEST['mode'];
        $id = $_REQUEST['id'];
        
        echo "
        <p>
        tag person:<br>
        <form action='' name='person_asset'>
            <input type='hidden' name='edit' value='tag_person'>
            <input type='hidden' name='mode' value='$mode'>
            <input type='hidden' name='id' value='$id'>
            <input type='hidden' name='asset_id' value='$asset_id'>
            <select name='person_id'>
                <option>select</option>
        ";

        $this->renderPersonsLinks('option');

        echo "
            </select>
            <input type='submit' value='tag person'>
        </form>
        <a target='edit' href='content/insert_person.php'>add new person</a> | 
        <a href='?edit=delete_tags&mode=$mode&id=$id&asset_id=$asset_id'>delete tags</a>
        ";
    }

    function renderCollectionSelector($asset) {
        $asset_id = $asset->primaryKey();
        $mode = $_REQUEST['mode'];
        $id = $_REQUEST['id'];
        
        echo "
        <p>
        collections:<br>
        <form action='' name='collection_asset'>
            <input type='hidden' name='mode' value='$mode'>
            <input type='hidden' name='id' value='$id'>
            <input type='hidden' name='asset_id' value='$asset_id'>
            <select name='collection_id'>
                <option>select</option>
        ";

        $this->renderCollectionLinks('option');

        echo "
            </select>
            <input type='radio' name='edit' value='add_collection_asset'>add |
            <input type='radio' name='edit' value='delete_collection_asset'>delete
            <input type='submit' value='modify collection'>
        </form>
        <p>
        ";
    }

    function renderDisplayableSelector($asset) {
        $asset_id = $asset->primaryKey();
        $mode = $_REQUEST['mode'];
        $id = $_REQUEST['id'];
        $display_status = $asset->displayStatus();

        switch ($display_status) {
            case '1':
                $visible_checked = ' checked';
                break;
            case '0':
                $hidden_checked = ' checked';
                break;
        }
        
        echo "
        <p>
        display status:<br>
        <form action='' name='displayable_asset'>
            <input type='hidden' name='mode' value='$mode'>
            <input type='hidden' name='id' value='$id'>
            <input type='hidden' name='asset_id' value='$asset_id'>
            <input type='hidden' name='edit' value='set_display_status'>
            <input type='radio' name='display_status' value='1' $visible_checked>visible |
            <input type='radio' name='display_status' value='0' $hidden_checked>hidden |
            <input type='submit' value='set display status'>
        </form>
        <p>
        ";
    }

    ###
    # instrument methods
    ###

    function renderInstrumentsLinks() {
        $instruments = array('voice','drums','bass','piano','tenor sax','alto sax','baritone sax','flute','trumpet','trombone','tuba','guitar','organ','tap','bass clarinet','clarinet','soprano sax','vibes','harmonica');

        uasort($instruments, array('DisplayMethods', 'sortArrayAlphabetical'));

        echo "<div class='section_head'>instrument</div>";

        foreach($instruments as $instrument) {
            $url_encoded_instrument = urlencode($instrument);
            echo "<a href=?instrument=$url_encoded_instrument>";
            echo "$instrument";
            echo "</a><p>";
        }
    }

    function renderInstrumentPersons($instrument) {
        $p_util = new Persons();
        $persons = $p_util->getInstrumentPersons($instrument);
        uasort($persons, array('DisplayMethods', 'sortPerson'));

        echo "$instrument<p>";

        $mode = isset($_GET['mode']) ? $_GET['mode'] : '';

        foreach($persons as $person) {
            $this->renderPersonLink($person, $mode);
        }
    }

    function sortArrayAlphabetical ($a, $b) {
        if ($a == $b) {
            return 0;
        }
        return ($a < $b) ? -1 : 1;
    }

    ###
    # about methods
    ###

    function renderAbout() {
        echo "
            <p>&nbsp;<p>

            All photographs &copy; 2014, 2015, 2016 Ben Green<p>

            Notebook &copy; 2014, 2015 Judy Tibbles<p>

            Contact: <a href='mailto:photo@bengreen.net'>photo@bengreen.net</a><p>

            Prints Available<p>

<!--
            11\" x 17\" $10<br>
            13\" x 19\" $20<br>
            16\" x 22\" $40<br>
-->

            <p>&nbsp;<p>
        
        ";
    }

}

?>

