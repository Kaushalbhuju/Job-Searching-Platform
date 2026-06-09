<?php
require_once(LIB_PATH.DS."config.php");

class Database {
	private $server   = server;
	private $user     = user;
	private $pass     = pass;
	private $database = database_name;
	
	public $conn;
	public $query;
	public $result;
	
	function __construct(){
		$this->open_connection();
	}
	
	public function open_connection(){
		$this->conn = new mysqli($this->server, $this->user, $this->pass, $this->database);
		if ($this->conn->connect_error) {
			die("Connection failed: " . $this->conn->connect_error);
		}
	}
	
	public function setQuery($sql=""){
		$this->query = $sql;
	}
	
	public function executeQuery(){
		$this->result = $this->conn->query($this->query);
		if (!$this->result) {
			error_log("Database query failed: " . $this->conn->error . " Query: " . $this->query);
			// Instead of dying, return false to allow calling function to handle the error
			return false;
		}
		return $this->result;
	}
	
	public function loadResultList(){
		$cur = $this->executeQuery();
		$array = array();
		// Check if $cur is a valid result set before fetching
		if ($cur) {
			while ($row = $cur->fetch_object()) {
				$array[] = $row;
			}
		}
		return $array;
	}
	
	public function loadSingleResult(){
		$cur = $this->executeQuery();
		// Check if $cur is a valid result set before fetching
		if ($cur && $cur->num_rows > 0) {
			return $cur->fetch_object();
		} else {
			return null;
		}
	}
	
	public function getFieldsOnOneTable($table){
		$this->setQuery("DESCRIBE " . $table);
		$cur = $this->executeQuery();
		$array = array();
		// Check if $cur is a valid result set before fetching
		if ($cur) {
			while ($row = $cur->fetch_object()) {
				$array[] = $row->Field;
			}
		}
		return $array;
	}
	
	public function num_rows($result_set){
		return $result_set->num_rows;
	}
	
	public function insert_id(){
		return $this->conn->insert_id;
	}
	
	public function affected_rows(){
		return $this->conn->affected_rows;
	}
	
	public function escape_value($value){
		return $this->conn->real_escape_string($value);
	}
	
	public function close_connection(){
		if(isset($this->conn)){
			$this->conn->close();
		}
	}
	
	public function error(){
		return $this->conn->error;
	}
}

$mydb = new Database();
?>


