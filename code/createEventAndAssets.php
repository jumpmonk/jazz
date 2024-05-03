<?php # require_once("../jazz/code/PhotoDB.php") ?>
<?php require_once("{$_SERVER['DOCUMENT_ROOT']}/code/PhotoDB.php") ?>

<pre>
<?php

# url to load:
# http://photo.bengreen.net/code/createEventAndAssets.php
# note change insert switch and dir. check import values.

#### insert switch below ###
$insert = 0;


#### for one dir #####
# $dir = '../music/2014/shows/20141207';
 $dir = '../music/2016/shows/20161120';
# $dir = '../music/2016/judys_notebook/20160214';
createEventAndAssets($dir, $insert);

#### for sub dirs ####
$top_dir = '../music/2016/shows';
# createEventsAndAssets($top_dir, $insert);

function createEventsAndAssets($dir, $insert) {
    $dirs = scandir($dir);

    while ($sub_dir = each($dirs)) {
        $sub_dir = $sub_dir[1];
        $sub_dir_path = "$dir/$sub_dir";

        $exclude_dir = preg_match("/\.$/", $sub_dir_path);

        if (is_dir($sub_dir_path) && ! $exclude_dir) {
            createEventAndAssets($sub_dir_path, $insert);
        }
    }
}

# note that dir must be date named directory
function createEventAndAssets($dir, $insert) {

    $path_parts_dir = pathinfo($dir);
    $dir_name = $path_parts_dir['basename'];

    $event_date = getDBDateFromDirName($dir_name);

    # standard import
    $location_id = 1; # clyde's
    $leader_id = 1; # ron
    $name = "Ron Steen Jam";
    $notes;
    $type = "music show";
    $event_id;

/*
    # special import
    $location_id = 12; # revolution hall
    $leader_id = 120; # brian blade
    $name = "Brian Blade and The Fellowship & Alicia Olatuja";
    $notes;
    $type = "music show";
    $event_id;
*/

/*
    # judy's notebook values
    $location_id = 1; # clyde's
    $leader_id = 1; # ron
    $name = "Judy's Notebook";
    $notes;
    $type = "judys notebook";
    $event_id;
*/

    $photo_db = new PhotoDB();


    if ($insert) {
        $event_id = $photo_db->insertEvent($location_id, $leader_id, $name, $event_date, $notes, $type);
    }
    echo "event_id: $event_id, location_id: $location_id, leader_id: $leader_id, name: $name, date: $event_date, notes: $notes, type: $type\n";

    # add path to large images
    $dir .= '/content/images/large';
    

    ## get files
    $strip_from_path = '/\/htdocs\/photo\//';
    $files = scandir($dir);
    while ($file = each($files)) {
        $file = $file[1];
        $full_path = "$dir/$file";
        if (is_file($full_path)) {
            $large_image_full_path = realpath($full_path);
            $large_image_path = preg_replace($strip_from_path, '', $large_image_full_path);
            
            $thumb_image_full_path = preg_replace('/\/large\//', '/thumb/', $large_image_full_path);
            if (is_file($thumb_image_full_path)) {
                $thumb_image_path = preg_replace($strip_from_path, '', $thumb_image_full_path);
            }

            $path_parts = pathinfo($large_image_full_path);
            $file_name = $path_parts['basename'];
            $file_type = $path_parts['extension'];

            $directory_path = '';
            $lightroom = 1;
            $title;
            $caption;
            $author;

            echo "event_id: $event_id, file_name = $file_name, directory_path = $directory_path, large_image_path = $large_image_path, thumbnail_image_path = $thumb_image_path, lightroom = $lightroom, title = $title, caption = $caption, notes = $notes, author = $author, file_type = $file_type, date = $event_date\n";

            if ($insert) {
                $asset_id = $photo_db->insertAsset($event_id, $file_name, $directory_path, $large_image_path, $thumb_image_path, $lightroom, $title, $caption, $notes, $author, $file_type, $event_date);
            }
        }
    }
}

function getDBDateFromDirName($dir_name) {
    preg_match('/(\d\d\d\d)(\d\d)(\d\d)/', $dir_name, $matches);
    $year = $matches[1];
    $month = $matches[2];
    $day = $matches[3];

    $event_date = "$year-$month-$day";
    return $event_date;
}

?>

</pre>
