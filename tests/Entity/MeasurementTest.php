<?php

namespace App\Tests\Entity;

use App\Entity\Measurement;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class MeasurementTest extends TestCase
{
    public static function dataGetFahrenheit(): array
    {
        return [
            ['0', '32'],
            ['-100', '-148'],
            ['100', '212'],
            ['0.5', '32.9'],
            ['67', '152.6'],
            ['13', '55.4'],
            ['-12.5', '9.5'],
            ['25.5', '77.9'],
            ['-5.5', '22.1'],
            ['37.5', '99.5'],
        ];

    }

    #[DataProvider('dataGetFahrenheit')]
    public function testGetFahrenheit(string $celsius, string $expectedFahrenheit): void
    {
        $measurement = new Measurement();
        $measurement->setTemperatureCelsius($celsius);

        $this->assertEquals(
            $expectedFahrenheit,
            $measurement->getFahrenheit(),
            "Oczekiwane {$expectedFahrenheit}°F dla {$celsius}°C, otrzymano {$measurement->getFahrenheit()}°F"
        );
    }
}
