<?php
class MyModel
{
    public function getAllRecordsModel()
    {
        return [
            ['id' => 1, 'name' => 'Sunset', 'size' => 1024, 'imagepath' => '/images/sunset.jpg'],
            ['id' => 2, 'name' => 'Forest', 'size' => 2048, 'imagepath' => '/images/forest.jpg'],
            ['id' => 3, 'name' => 'Ocean', 'size' => 1536, 'imagepath' => '/images/ocean.jpg'],
        ];
    }
}