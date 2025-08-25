<?php

namespace Issam\FsmModuloThree;

/**
 * User-facing calculator for modular arithmetic using FSM.
 */
class ModuloCalculator
{
    private array $states;
    private FiniteStateMachine $fsm;

    public function __construct(
        private int $modulus = 3,
        private int $base = 2
    ) {
        if ($this->modulus < 1) {
            throw new \InvalidArgumentException("Modulus must be at least 1");
        }
        if ($this->base < 2 || $this->base > 10) {
            throw new \InvalidArgumentException("Base must be at least 2 and at most 10");
        }
        $this->initStates();
        $this->initFSM();
    }

    public function calculate(string $input): int
    {
        if ($input === "") {
            throw new \InvalidArgumentException("Input string cannot be empty");
        }
        if (!preg_match('/^[0-9]+$/', $input)) {
            throw new \InvalidArgumentException("Input must be a string of digits");
        }
        $digits = array_map('intval', str_split($input));
        foreach ($digits as $digit) {
            if ($digit < 0 || $digit >= $this->base) {
                throw new \InvalidArgumentException("Input contains digits outside base {$this->base}");
            }
        }
        $finalState = $this->fsm->run($digits);

        return $finalState->output;
    }

    private function initStates(): void
    {
        $this->states = [];
        for ($i = 0; $i < $this->modulus; $i++) {
            $this->states[$i] = new State($i);
        }
    }

    private function initFSM(): void
    {
        $alphabet = range(0, $this->base - 1);
        $finalStates = $this->states; // All states are final states in case of Modulo
        $this->fsm = new FiniteStateMachine(
            $this->states,
            $alphabet,
            $this->states[0],
            $finalStates,
            new ModuloTransitionFunction($this->modulus, $this->base, $this->states)
        );
    }
}
