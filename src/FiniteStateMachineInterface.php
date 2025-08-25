<?php

namespace Issam\FsmModuloThree;

interface FiniteStateMachineInterface
{
    public function run(array $inputSymbols): State;
}
