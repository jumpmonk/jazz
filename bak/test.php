<?php include $_SERVER['DOCUMENT_ROOT'].'/code/PhotoDB.php' ?>
<?php echo $_SERVER['DOCUMENT_ROOT'] ?>



<p>
<pre>
<?php

    $photo_db = new PhotoDB();

    echo "\n\n<b>events with details:</b>\n";
    $events_with_details = $photo_db->getEventsWithDetails();
    echo print_r($events_with_details) . "\n";

    echo "\n\n<b>events assets details:</b>\n";
    $event_assets = $photo_db->getEventAssets(1);
    echo print_r($event_assets) . "\n";

/*
    echo "\n\n<b>people:</b>\n";
    $photo_db->print_table('person_tbl');

    echo "\n\n<b>events:</b>\n";
    $photo_db->print_table('event_tbl');

    echo "\n\n<b>locations:</b>\n";
    $photo_db->print_table('location_tbl');

    echo "\n\n<b>assets:</b>\n";
    $photo_db->print_table('asset_tbl');

    echo "\n\n<b>people_assets:</b>\n";
    $photo_db->print_table('person_asset_tbl');
*/

?>
</pre>

<?php  // phpinfo(); ?>
