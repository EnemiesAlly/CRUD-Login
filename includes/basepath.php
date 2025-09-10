
<?php

$doc = rtrim(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])), '/');
$root = rtrim(str_replace('\\', '/', realpath(__DIR__ . '/..')), '/');
$BASE = str_replace($doc, '', $root);
