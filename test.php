<?php
$notes=["Said"=>13,"Badr"=>16,"Najat"=>15];
$notes["ali"]=10;
unset($notes["Najat"]);
ksort($notes);
arsort($notes);
     $Moyenne=array_sum(array_values($notes))/count($notes);

?>