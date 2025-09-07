<?php 

$doc = rtrim(str_replace('\\', '/',realpath($_SERVER['DOCUMENT_ROOT'])), '/');
$root = rtrim(str_replace('\\','/',realpath(dirname(__DIR__))), '/');
$BASE = str_replace($doc, '', $root);


