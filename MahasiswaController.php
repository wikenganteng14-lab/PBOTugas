<?php

include_once dirname(_DIR_)."/config/Database.php";
include_once dirname(_DIR_)."/models/Mahasiswa.php";

class mahasiswaController {

public $model;

public function_construct () {

  $database = new Database();
  $db = $database->connect();

  $this->model = new Mahasiswa($db);

  }
}
?>