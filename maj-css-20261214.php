<?php
$d=__DIR__;$z=glob($d.'/*.zip');
if(!$z){die('zip introuvable');}
$a=new ZipArchive;
if($a->open($z[0])===true){$a->extractTo($d);$a->close();unlink($z[0]);echo 'OK css';unlink(__FILE__);}else{echo 'erreur zip';}
