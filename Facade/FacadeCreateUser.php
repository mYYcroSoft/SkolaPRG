<?php

class Authenticator {
	public function authenticate(int $id, string $name): void {
		echo "Uživatel s id [$id] a jménem [$name], prošel kontrolou!\n";
	}
}

class CraeteProcess {
	public function create (int $id, string $name, string $pass): void {
		echo "Uživatel s id [$id] a jménem [$name], byl vytvořen!\n";
		echo "Heslo uživatele $name = $pass\n";
	} 
}

class Database {
	public function insert(int $id): void {
		echo "$id uživatel byl zapsán do databáze!\n";
	} 
}

class UserCreate {
	public function __construct(){
		$this->authenticator = new Authenticator();
		$this->process = new CraeteProcess();
		$this->database = new Database();
	}
	
	public function create(int $id, string $name, string $pass): void {
		$this->authenticator->authenticate($id, $name);
		$this->process->create($id,$name,$pass);
		$this->database->insert($id);
	}
}

$user = new UserCreate();
$user->create(25, "Pepa", "1234");