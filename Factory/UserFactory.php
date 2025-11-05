<?php

interface UserAccount {
	public function getPermission(): string;
}

Class AdminUser implements UserAccount {
	public function getPermission(): string {
		return "Má plný přístup ke správě systému.";
	}
}

Class RegularUser implements UserAccount {
	public function getPermission(): string {
		return "Má přístup k běžným funkcím.";
	}
}

Class GuestUser implements UserAccount {
	public function getPermission(): string {
		return "Má omezený přístup.";
	}
}

Class UserFactory {
	public static function create(string $type): UserAccount {
		return match($type){
			'admin' => new AdminUser(),
			'regular' => new RegularUser(),
			'guest' => new GuestUser(),
			default => throw new Exception("Neznámý typ uživatele"),
		};
	}
}

$admin = UserFactory::create('admin');
echo $admin->getPermission();

