<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Issam\FsmModuloThree\ModuloTransitionFunction;
use Issam\FsmModuloThree\State;

class ModuloTransitionFunctionTest extends TestCase
{
    public function testConstructorValid()
    {
        $states = [new State(0), new State(1), new State(2)];
        $tf = new ModuloTransitionFunction(3, 2, $states);
        $this->assertInstanceOf(ModuloTransitionFunction::class, $tf);
    }

    public function testConstructorInvalidStatesCount()
    {
        $states = [new State(0), new State(1)];
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('States array must have exactly 3 elements');
        new ModuloTransitionFunction(3, 2, $states);
    }

    public function testConstructorInvalidBase()
    {
        $states = [new State(0), new State(1), new State(2)];
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Base must be a positive integer');
        new ModuloTransitionFunction(3, 0, $states);
    }

    public function testConstructorInvalidModulus()
    {
        $states = [new State(0), new State(1), new State(2)];
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Modulus must be a positive integer');
        new ModuloTransitionFunction(0, 2, $states);
    }

    public function testCallValidTransition()
    {
        $states = [new State(0), new State(1), new State(2)];
        $tf = new ModuloTransitionFunction(3, 2, $states);
        $next = $tf->call($states[0], 1); // (0*2+1)%3=1
        $this->assertSame($states[1], $next);
    }

    public function testCallInvalidCurrentState()
    {
        $states = [new State(0), new State(1), new State(2)];
        $tf = new ModuloTransitionFunction(3, 2, $states);
        $invalidState = new State(99);
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid current state');
        $tf->call($invalidState, 1);
    }

    public function testCallInvalidSymbol()
    {
        $states = [new State(0), new State(1), new State(2)];
        $tf = new ModuloTransitionFunction(3, 2, $states);
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid input symbol');
        $tf->call($states[0], 3); // symbol not in base 2
    }
}
