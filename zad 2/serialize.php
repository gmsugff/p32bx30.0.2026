<?php
require_once 'Picture.php';

$pic = new Picture(10, 'Mountains', 4096, '/uploads/mountains.png');
$serialized = serialize($pic);
file_put_contents('picture_data.txt', $serialized);
echo "Объект сериализован и сохранён в picture_data.txt";