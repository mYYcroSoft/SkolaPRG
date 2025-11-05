<?php

// 1. Rozhraní
interface Transport {
    public function move(): void;
}

// 2. Konkrétní třídy
class Car implements Transport {
    public function move(): void {
        echo "Auto jede po silnici.";
    }
}

class Bike implements Transport {
    public function move(): void {
        echo "Kolo jede po cyklostezce.";
    }
}

// 3. Factory třída
class TransportFactory {
    public static function create(string $type): Transport {
        return match($type) {
            'car' => new Car(),
            'bike' => new Bike(),
            default => throw new Exception("Neznámý typ dopravy."),
        };
    }
}

// 4. Příklad použití
$transport = TransportFactory::create('bike');
$transport->move();


// Příklad 2 - Zvířata

interface Animal {
    public function speak(): string;
}

class Dog implements Animal {
    public function speak(): string {
        return "Haf haf!";
    }
}

class Cat implements Animal {
    public function speak(): string {
        return "Mňau!";
    }
}

class AnimalFactory {
    public static function create(string $type): Animal {
        return match($type) {
            'dog' => new Dog(),
            'cat' => new Cat(),
            default => throw new Exception("Neznámý typ zvířete"),
        };
    }
}

// Použití:
$zvire1 = AnimalFactory::create('dog');
echo $zvire1->speak(); // Haf haf!

$zvire2 = AnimalFactory::create('cat');
echo $zvire2->speak(); // Mňau!

