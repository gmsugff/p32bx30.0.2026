<?php
class Picture
{
    public $id;
    public $name;
    public $size;
    public $imagepath;

    public function __construct($id, $name, $size, $imagepath)
    {
        $this->id = $id;
        $this->name = $name;
        $this->size = $size;
        $this->imagepath = $imagepath;
    }

    public function getSummary()
    {
        return "Picture #{$this->id}: {$this->name}, {$this->size} bytes, path: {$this->imagepath}";
    }
}