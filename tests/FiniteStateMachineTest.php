<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Issam\FsmModuloThree\FiniteStateMachine;
use Issam\FsmModuloThree\State;
use Issam\FsmModuloThree\ModuloTransitionFunction;

class FiniteStateMachineTest extends TestCase
{
    public function testEmptyStatesArray()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('States array cannot be empty');
        new FiniteStateMachine(
            [],
            [],
            new State(0),
            [],
            new ModuloTransitionFunction(1, 1, [new State(0)])
        );
    }

    public function testEmptyAlphabet()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Alphabet cannot be empty');
        new FiniteStateMachine(
            [new State(0)],
            [],
            new State(0),
            [new State(0)],
            new ModuloTransitionFunction(1, 1, [new State(0)])
        );
    }

    public function testInitialStateNotInStatesArray()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Initial state must be in states array');
        new FiniteStateMachine(
            [new State(0)],
            [0],
            new State(1),
            [new State(0)],
            new ModuloTransitionFunction(1, 1, [new State(0)])
        );
    }

    public function testFinalStateNotInStatesArray()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('All final states must be in states array');
        $states = [new State(0)];
        new FiniteStateMachine(
            $states,
            [0],
            $states[0],
            [new State(1)], // invalid final state
            new ModuloTransitionFunction(1, 1, [new State(0)])
        );
    }

    public function testValidFiniteStateMachine()
    {
        $states = [new State(0)];
        $fsm = new FiniteStateMachine(
            $states,
            [0],
            $states[0],
            $states,
            new ModuloTransitionFunction(1, 1, [new State(0)])
        );
        $this->assertInstanceOf(FiniteStateMachine::class, $fsm);
    }

    public function testRunWithInvalidInputSymbol()
    {
        $states = [new State(0)];
        $fsm = new FiniteStateMachine(
            $states,
            [0],
            $states[0],
            $states,
            new ModuloTransitionFunction(1, 1, $states)
        );
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Input symbol 1 not in alphabet');
        $fsm->run([1]); // 1 is not in the alphabet [0]
    }

    public function testRunWithValidInputSymbols()
    {
        $states = [new State(0), new State(1)];
        $fsm = new FiniteStateMachine(
            $states,
            [0, 1],
            $states[0],
            $states,
            new ModuloTransitionFunction(2, 3, $states)
        );
        $this->assertInstanceOf(State::class, $fsm->run([0, 1]));
    }
}

