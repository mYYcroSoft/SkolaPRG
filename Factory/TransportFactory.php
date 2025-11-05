<?php

interface doprava {
    public function drive(): void;
}


class Car implements doprava {
    public function drive(): void {
        echo "Auto jede po silnici.";
    }
}

class Boat implements doprava {
    public function drive(): void {
        echo "Loď pluje po vodě.";
    }
}

class Doprava {
  public static function create(string $type): doprava {
    return match($type){
        'car' => new Car(),
        'boat' => new Boat(),
        default => throw new Exception("Neznámý typ dopravy."),
    };
  }
}

$transport = Doprava::create('boat');
$transport->drive();

