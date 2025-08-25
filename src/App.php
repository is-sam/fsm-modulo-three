<?php

namespace Issam\FsmModuloThree;

class App
{
    public function run()
    {
        $binaryModulo3Calculator = new ModuloCalculator(); // default 3, 2
        $result = $binaryModulo3Calculator->calculate("11");
        print("11 mod 3 = " . $result . PHP_EOL);

        $decimalModulo3Calculator = new ModuloCalculator(10, 3);
        $result2 = $decimalModulo3Calculator->calculate("21");
        print("21 mod 10 = " . $result2 . PHP_EOL);
    }
}
