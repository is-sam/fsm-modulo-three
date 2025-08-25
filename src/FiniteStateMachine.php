<?php

namespace Issam\FsmModuloThree;

/**
 * General-purpose Finite State Machine engine.
 * Handles state transitions and input processing.
 */
class FiniteStateMachine implements FiniteStateMachineInterface
{
     /**
      * @param State[] $states Array of possible states
      * @param array $alphabet Array of valid input symbols
      * @param State $initialState The initial state
      * @param State[] $finalStates Array of final/accepting states
      * @param TransitionFunctionInterface $transitionFunction Transition logic
      */
    public function __construct(
        private array $states,
        private array $alphabet,
        private State $initialState,
        private array $finalStates,
        private TransitionFunctionInterface $transitionFunction
    ) {
        if (empty($states)) {
            throw new \InvalidArgumentException("States array cannot be empty");
        }
        if (empty($alphabet)) {
            throw new \InvalidArgumentException("Alphabet cannot be empty");
        }
        if (!in_array($initialState, $states, true)) {
            throw new \InvalidArgumentException("Initial state must be in states array");
        }
        foreach ($finalStates as $state) {
            if (!in_array($state, $states, true)) {
                throw new \InvalidArgumentException("All final states must be in states array");
            }
        }
    }

    public function run(array $inputSymbols): State
    {
        foreach ($inputSymbols as $symbol) {
            if (!in_array($symbol, $this->alphabet, true)) {
                throw new \InvalidArgumentException("Input symbol $symbol not in alphabet");
            }
        }
        $currentState = $this->initialState;
        foreach ($inputSymbols as $symbol) {
            $currentState = $this->transitionFunction->call($currentState, $symbol);
        }
        return $currentState;
    }
}
