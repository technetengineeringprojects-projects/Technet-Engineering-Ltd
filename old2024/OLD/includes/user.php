<?php
require_once('database.php');

class User{	
	protected static $table_name="users";
	protected static $db_fields=array('id', 'firstname', 'lastname', 'email', 'password', 'occupation', 'phone', 'status');	
	public $id;
	public $firstname;
	public $lastname;
	public $email;		
	public $password;
	public $occupation;
	public $phone;
	public $status;
	
	public static function make($id, $firstname, $lastname, $email, $password, $occupation, $phone, $status){
		$user = new User();
		$user->firstname = $firstname;
		$user->lastname = $lastname;
		$user->email = $email;
		$user->password = $password;
		$user->occupation = $occupation;
		$user->phone = $phone;
		$user->status = $status;
		return $user;
	}	

  public function full_name() {
    if(isset($this->firstname) && isset($this->lastname)) {
      return $this->firstname . " " . $this->lastname;
    } else {
      return "";
    }
  }

	public static function authenticate($email="", $password="") {
    global $database;
    $email = $database->escape_value($email);
    $password = $database->escape_value($password);
    $sql  = "SELECT * FROM users ";
    $sql .= "WHERE email = '{$email}' ";
    $sql .= "AND password = '{$password}' ";
    $sql .= "LIMIT 1";
    $result_array = self::find_by_sql($sql);
		return !empty($result_array) ? array_shift($result_array) : false;
	}	
	
	public static function checkExistingUser($email="") {
    global $database;
    $email = $database->escape_value($email);
    $sql  = "SELECT * FROM users ";
    $sql .= "WHERE email = '{$email}' ";
    $sql .= "LIMIT 1";
    $result_array = self::find_by_sql($sql);
		return !empty($result_array) ? array_shift($result_array) : false;
	}	
	
	public static function find_by_email($email="") {
    global $database;
    $email = $database->escape_value($email);
    $sql  = "SELECT * FROM users ";
    $sql .= "WHERE email = '{$email}' ";
    $sql .= "LIMIT 1";
    $result_array = self::find_by_sql($sql);
		return !empty($result_array) ? array_shift($result_array) : false;
	}
	
	public static function checkuser($email="") {
    global $database;
    $email = $database->escape_value($email);
    $sql  = "SELECT * FROM users ";
    $sql .= "WHERE email = '{$email}' ";
    $sql .= "LIMIT 1";
    $result_array = self::find_by_sql($sql);
		return !empty($result_array) ? array_shift($result_array) : false;
	}

	public static function search_user($q) {
    global $database;
    $sql = "SELECT * FROM ".self::$table_name . " WHERE firstname LIKE '%{$q}%' OR lastname LIKE '%{$q}%' ORDER BY id LIMIT 5";
    return self::find_by_sql($sql);
	}  
	// Common Database Methods
  public static function find_all() {
		return self::find_by_sql("SELECT * FROM ".self::$table_name);
  }   
  public static function find_last() {
		$result_array = self::find_by_sql("SELECT * FROM " . self::$table_name . " ORDER BY id DESC LIMIT 1");
			return !empty($result_array) ? array_shift($result_array) : false;
  }  
  public static function find_online() {
		return self::find_by_sql("SELECT * FROM " .self::$table_name . " WHERE status = 'online'");
  }   
  public static function find_home_display() {
		return self::find_by_sql("SELECT * FROM " .self::$table_name . " LIMIT 18");
  } 
	public static function find_all_suggested() {
    global $database;
    $sql = "SELECT * FROM " . self::$table_name . "  ORDER BY RAND()";
    return self::find_by_sql($sql);
	}
  
	  public static function find_by_id($id) {
		$result_array = self::find_by_sql("SELECT * FROM ".self::$table_name." WHERE id={$id} LIMIT 1");
			return !empty($result_array) ? array_shift($result_array) : false;
	  }  
  
  public static function find_by_sql($sql="") {
    global $database;
    $result_set = $database->query($sql);
    $object_array = array();
    while ($row = $database->fetch_array($result_set)) {
      $object_array[] = self::instantiate($row);
    }
    return $object_array;
  }

	public static function count_all() {
	  global $database;
	  $sql = "SELECT COUNT(*) FROM ".self::$table_name;
    $result_set = $database->query($sql);
	  $row = $database->fetch_array($result_set);
    return array_shift($row);
	}

	private static function instantiate($record) {
    $object = new self;
		foreach($record as $attribute=>$value){
		  if($object->has_attribute($attribute)) {
		    $object->$attribute = $value;
		  }
		}
		return $object;
	}
	
	private function has_attribute($attribute) {
	  return array_key_exists($attribute, $this->attributes());
	}

	protected function attributes() { 
	  $attributes = array();
	  foreach(self::$db_fields as $field) {
	    if(property_exists($this, $field)) {
	      $attributes[$field] = $this->$field;
	    }
	  }
	  return $attributes;
	}
	
	protected function sanitized_attributes() {
	  global $database;
	  $clean_attributes = array();
	  foreach($this->attributes() as $key => $value){
	    $clean_attributes[$key] = $database->escape_value($value);
	  }
	  return $clean_attributes;
	}
	
	public function save() {
	  return isset($this->id) ? $this->update() : $this->create();
	}
	
	public function create() {
		global $database;
		$attributes = $this->sanitized_attributes();
	  $sql = "INSERT INTO ".self::$table_name." (";
		$sql .= join(", ", array_keys($attributes));
	  $sql .= ") VALUES ('";
		$sql .= join("', '", array_values($attributes));
		$sql .= "')";
	  if($database->query($sql)) {
	    $this->id = $database->insert_id();
	    return true;
	  } else {
	    return false;
	  }
	}

	public function update() {
	  global $database;
		$attributes = $this->sanitized_attributes();
		$attribute_pairs = array();
		foreach($attributes as $key => $value) {
		  $attribute_pairs[] = "{$key}='{$value}'";
		}
		$sql = "UPDATE ".self::$table_name." SET ";
		$sql .= join(", ", $attribute_pairs);
		$sql .= " WHERE id=". $database->escape_value($this->id);
	  $database->query($sql);
	  return ($database->affected_rows() == 1) ? true : false;
	}

	public function delete() {
		global $database;
	  $sql = "DELETE FROM ".self::$table_name;
	  $sql .= " WHERE id=". $database->escape_value($this->id);
	  $sql .= " LIMIT 1";
	  $database->query($sql);
	  return ($database->affected_rows() == 1) ? true : false;
	}

}

?>