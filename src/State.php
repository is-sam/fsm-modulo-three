<?php

namespace Issam\FsmModuloThree;

class State
{
    public function __construct(
        public readonly int $output
    ) {
    }
}
