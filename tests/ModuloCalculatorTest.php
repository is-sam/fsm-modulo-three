<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Issam\FsmModuloThree\ModuloCalculator;
use Issam\FsmModuloThree\FiniteStateMachine;
use Issam\FsmModuloThree\State;

class ModuloCalculatorTest extends TestCase
{
    public function testModuloCalculatorInstanciates()
    {
        $calculator = new ModuloCalculator();
        $this->assertInstanceOf(ModuloCalculator::class, $calculator);
    }

    public function testBaseBetweenTwoAndTen()
    {
        $this->assertInstanceOf(ModuloCalculator::class, new ModuloCalculator(3, 2));
        $this->assertInstanceOf(ModuloCalculator::class, new ModuloCalculator(3, 10));
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Base must be at least 2 and at most 10');
        new ModuloCalculator(3, 1);
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Base must be at least 2 and at most 10');
        new ModuloCalculator(3, 11);
    }

    public function testModulusBetweenOneAndTen()
    {
        $this->assertInstanceOf(ModuloCalculator::class, new ModuloCalculator(1, 2));
        $this->assertInstanceOf(ModuloCalculator::class, new ModuloCalculator(10, 2));
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Modulus must be at least 1');
        new ModuloCalculator(0, 2);
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Modulus must be at most 10');
        new ModuloCalculator(11, 2);
    }

    public function testBinaryModuloThreeExample()
    {
        $calculator = new ModuloCalculator();
        $this->assertSame(1, $calculator->calculate("1101")); // 13 mod 3 = 1
    }

    public function testDecimalModuloTenExample()
    {
        $calculator = new ModuloCalculator(10, 10);
        $this->assertSame(1, $calculator->calculate("21")); // 21 mod 10 = 1
    }

    public function testModuloOneExample()
    {
        $calculator = new ModuloCalculator(1, 2);
        $this->assertSame(0, $calculator->calculate("1")); // any number mod 1 = 0
    }

    public function testEmptyInput()
    {
        $calculator = new ModuloCalculator();
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Input string cannot be empty');
        $calculator->calculate(""); // Empty string should throw an exception
    }

    public function testInvalidInputThrows()
    {
        $calculator = new ModuloCalculator();
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Input contains digits outside base 2');
        $calculator->calculate("2"); // Invalid for base 2
    }

    public function testLargeInput()
    {
        $calculator = new ModuloCalculator(3, 10);
        $input = str_repeat("1", 100); // Large binary number
        $result = $calculator->calculate($input);
        $bigNumberMod3 = (int)$input % 3;
        $this->assertSame($bigNumberMod3, $result);
    }
}
