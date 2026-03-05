<?php
namespace Vehicles;
class Car
{
    // property declaration
    public $engine;
    public $body;
    public $wheels;
    protected $model;
    public $isMoving;

    // constructor declaration
    public function __construct($model, $engine, $wheels, $body)
    {
        $this->model = $model;
        $this->engine = $engine;
        $this->wheels = $wheels;
        $this->body = $body;
        $this->isMoving = false;
    }

    public function message()
    {
        return "My car is a " . $this->model . " with a " . $this->engine . " engine, " . $this->wheels . " wheels, and a " . $this->body . " body." . ($this->isMoving ? " It is currently moving." : " It is currently stationary.");
    }

    public function getModel()
    {
        return $this->model;
    }

    public function startMoving()
    {
        if (!$this->isMoving) {
            $this->isMoving = true;
            return "The {$this->model} is now moving.";
        }
        return "The {$this->model} is already moving.";
    }

    public function stopMoving()
    {
        if ($this->isMoving) {
            $this->isMoving = false;
            return "The {$this->model} has stopped.";
        }
        return "The {$this->model} is already stationary.";
    }

    public function turn($direction)
    {
        if ($this->isMoving) {
            return "The {$this->model} is turning {$direction}.";
        }
        return "The {$this->model} is stationary and cannot turn.";
    }

    public function getWheels()
    {
        return "The {$this->model} has {$this->wheels} wheels.";
    }
}
class GermanCar extends Car
{
    protected $countryOfOrigin = "Germany";

    public function __construct($model, $engine, $wheels, $body)
    {
        parent::__construct($model, $engine, $wheels, $body);
    }

    public function message()
    {
        return "My German car is a " . $this->model . " with a " . $this->engine . " engine, " . $this->wheels . " wheels, and a " . $this->body . " body." . ($this->isMoving ? " It is currently moving." : " It is currently stationary.");
    }
}

$Toyota = new Car("Toyota Camry", "Toyota Camry", 4, "sedan");
echo $Toyota->message();
echo $Toyota->startMoving();
echo $Toyota->stopMoving();
echo $Toyota->getWheels();
echo $Toyota->turn('left');
echo $Toyota->getModel();
?>