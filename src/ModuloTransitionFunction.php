<?php

namespace Issam\FsmModuloThree;

/**
 * Transition function for modular arithmetic FSM.
 * Implements state transitions for modulo calculation.
 */
class ModuloTransitionFunction implements TransitionFunctionInterface
{
     /**
      * @param int $modulus Modulus for calculation
      * @param int $base Base of input numbers
      * @param State[] $states Array of FSM states
      */
    public function __construct(
        private int $modulus,
        private int $base,
        private array $states
    ) {
        if ($modulus <= 0) {
            throw new \InvalidArgumentException("Modulus must be a positive integer");
        }
        if ($base <= 0) {
            throw new \InvalidArgumentException("Base must be a positive integer");
        }
        if (count($states) !== $modulus) {
            throw new \InvalidArgumentException("States array must have exactly $modulus elements");
        }
    }

    public function call(State $currentState, int $symbol): State
    {
        if (!in_array($currentState, $this->states, true)) {
            throw new \InvalidArgumentException("Invalid current state");
        }
        if ($symbol < 0 || $symbol >= $this->base) {
            throw new \InvalidArgumentException("Invalid input symbol");
        }
        $nextIndex = ($currentState->output * $this->base + $symbol) % $this->modulus;
        return $this->states[$nextIndex];
    }
}
