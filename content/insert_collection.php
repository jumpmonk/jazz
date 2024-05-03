<?php include $_SERVER['DOCUMENT_ROOT'].'/code/Person.php' ?>
<?php include $_SERVER['DOCUMENT_ROOT'].'/code/Persons.php' ?>
<?php include $_SERVER['DOCUMENT_ROOT'].'/code/Event.php' ?>
<?php include $_SERVER['DOCUMENT_ROOT'].'/code/Events.php' ?>
<?php include $_SERVER['DOCUMENT_ROOT'].'/code/PhotoDB.php' ?>

<html>
<head>
    <title>jazz.bengreen.net</title>
    <link rel="shortcut icon" href="favicon_4.png">
    <link rel="stylesheet" href="http://photo.bengreen.net/music/common/css/photostyle.css" type="text/css"/>
</head>

<body>

<!--
<div class="shows">
<a href="?events=1">events</a> | <a href="?people=1">people</a><p> 
</div>
-->

<div class="thumbnails">

<?php

    ###
    # control
    ###

    if ($edit == 'insert_collection' && ($_SESSION['logged_in'] == 1)) {
        $photo_db = new PhotoDB();
        $photo_db->insertCollection($name, $visibility, '');
    }

    renderInsertCollectionForm();

    function renderInsertCollectionForm() {
        echo "
        <p>
        <table width='100%' height='100%' >
            <tr><td align='center' valign='top'>
            add collection<p>

            <table>
        <form action='' name='insert_collection'>
            <input type='hidden' name='edit' value='insert_collection'>
            <tr>
                <td>name:</td>
                <td><input type='text' name='name'></td>
            </tr>
            <tr>
                <td>visibility:</td>
                <td>
                <input type='radio' name='visibility' value='all'>all |
                <input type='radio' name='visibility' value='private'>private
                </td>
            </tr>
            <tr>
                <td/>
                <td>
                    <input type='submit' value='insert collection'>
                </td>
            </tr>
        </form>
        <table>

        </td></tr></table>
        <p>
        ";

    }

?>

</div>


</body>
</html>

