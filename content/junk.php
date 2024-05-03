<?php include $_SERVER['DOCUMENT_ROOT'].'/code/DisplayMethods.php' ?>


<pre>
<?php

$dm = new DisplayMethods();
 $instruments = $dm->selectInstrumentPersons('bass');
 echo var_dump($instruments);

?>
</pre>


