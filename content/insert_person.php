<?php include $_SERVER['DOCUMENT_ROOT'].'/code/Person.php' ?>
<?php include $_SERVER['DOCUMENT_ROOT'].'/code/Persons.php' ?>
<?php include $_SERVER['DOCUMENT_ROOT'].'/code/Event.php' ?>
<?php # include $_SERVER['DOCUMENT_ROOT'].'/code/Events.php' ?>
<?php include $_SERVER['DOCUMENT_ROOT'].'/code/PhotoDB.php' ?>

<html>
<head>
    <title>jazz.bengreen.net </title>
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

    if ($edit == 'insert_person' && ($_SESSION['logged_in'] == 1)) {
        $photo_db = new PhotoDB();
        $photo_db->insertPerson($first_name, $last_name, '', '');
    }

    renderInsertPersonForm();

    function renderInsertPersonForm() {
        echo "
        <p>
        <table width='100%' height='100%' >
            <tr><td align='center' valign='top'>
            add person<p>

            <table>
        <form action='' name='insert_person'>
            <input type='hidden' name='edit' value='insert_person'>
            <tr>
                <td>first_name:</td>
                <td><input type='text' name='first_name'></td>
            </tr>
            <tr>
                <td>last_name:</td>
                <td><input type='text' name='last_name'></td>
            </tr>
<!--
            <tr>
                <td>instrument:</td>
                <td><input type='text' name='instrument'></td>
            </tr>
-->
            <tr>
                <td/>
                <td>
                    <input type='submit' value='insert person'>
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

