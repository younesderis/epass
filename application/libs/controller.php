<?php
class Controller
{
    function __construct()
    {
        try {
            $this->db = new Database();		
		} catch (PDOException $e) {
            die('Database connection could not be established.');
        }
		$this->view = new View();
    }

    public function loadModel($name)
    {
        $path = MODELS_PATH . strtolower($name) . 'Model.php';

        if (file_exists($path)) {
            require_once MODELS_PATH . strtolower($name) . 'Model.php';
            $modelName = $name . 'Model';
            return new $modelName($this->db);
        }
    }
}
