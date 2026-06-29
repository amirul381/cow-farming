<?php

class database{
	
	
	public function __construct(){
		$this->connection();
	}
	
	// database conncection
	
	private function connection(){
		$dsn = "mysql:host=localhost;dbname=cow";
		$username = "root";
		$password = "";
		
		$link = new PDO($dsn, $username, $password);
		
		return $link;
		
	}
		
	// insert data	
	
	public function insert($querystring){
		$stmt =$this->connection()->prepare($querystring);
		$stmt->execute();	
	}
	

	
	
	
	// Show data by id	
	
	public function selectbyid($querystring){
		
		$stmt =$this->connection()->prepare($querystring);
		$stmt->execute();
		$data = $stmt->fetch(PDO::FETCH_OBJ);
		return $data;
	}
	
	
	
	
	// Show alldata	
	
	public function selectall($querystring){
		
		$stmt =$this->connection()->prepare($querystring);
		$stmt->execute();
		$alldata = $stmt->fetchAll();
		return $alldata;
	}

	//update data
	
		public function update($querystring){
			
		$stmt =$this->connection()->prepare($querystring);
		$stmt->execute();	
	}
	
	//delete data
	
	public function clear($querystring){
		
		$stmt =$this->connection()->prepare($querystring);
		$stmt->execute();	
	}
	

}	
	
		
		



?>