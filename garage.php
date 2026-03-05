namespace Garage;

use Vehicles\Car;

class Garage
{
    private $cars = [];

    public function addCar(Car $car)
    {
        $this->cars[] = $car;
    }

    public function listCars()
    {
        foreach ($this->cars as $car) {
            echo $car->message() . "\n";
        }
    }
}

for ($i = 0; $i < 5; $i++) {
    $car = new Car("Model $i", "Engine $i", 4, "Body $i");
    $garage = new Garage();
    $garage->addCar($car);
}