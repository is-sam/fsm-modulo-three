<?php

namespace Issam\FsmModuloThree;

interface TransitionFunctionInterface
{
    public function call(State $currentState, int $symbol): State;
}
