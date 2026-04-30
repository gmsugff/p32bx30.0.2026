<?php
require_once 'Picture.php';

$serialized = file_get_contents('picture_data.txt');
if ($serialized === false) {
    die('Не удалось прочитать файл.');
}
$restored = unserialize($serialized);
if ($restored instanceof Picture) {
    echo $restored->getSummary();
} else {
    echo 'Ошибка восстановления объекта.';
}