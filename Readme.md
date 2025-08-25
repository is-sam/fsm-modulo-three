# FSM Modulo Three

## Overview
This project implements a modular arithmetic calculator using a Finite State Machine (FSM) architecture in PHP. The main goal is to compute the remainder of a number (in any base ≤ 10) modulo a given modulus, using a general and extensible FSM design. The implementation is aligned with assignment requirements and best practices for code organization, logical separation, and test coverage.

## Thought Process & Design

### FSM Abstraction
The FSM module is designed as a general-purpose engine for processing sequences of input symbols according to a set of states, an alphabet, an initial state, final states, and a transition function. The abstraction is implemented via the following classes:
- `FiniteStateMachine`: Handles state transitions and input processing.
- `State`: Represents a state in the FSM.
- `TransitionFunctionInterface`: Defines the contract for transition logic.

This abstraction is independent of any specific problem domain and can be reused for any computation that fits the FSM model.

### Modulo Implementation
The modulo calculator is a specific application of the FSM abstraction. It uses:
- `ModuloTransitionFunction`: Implements the transition logic for modular arithmetic.
- `ModuloCalculator`: Configures the FSM for modulo calculations, providing a user-friendly API.

By separating the FSM engine from the modulo logic, the project remains extensible and maintainable, allowing other FSM-based computations to be implemented with minimal changes.

### Validation & Error Handling
All constructors and methods validate their inputs and throw clear exceptions for invalid states, symbols, base, or modulus. For the sake of this assignment, only PHP's built-in `InvalidArgumentException` is used for all validation errors. While custom exception classes could provide more granularity and extensibility, they were intentionally omitted to keep the implementation focused and aligned with assignment requirements.

### Testing
Comprehensive PHPUnit tests cover all edge cases, error handling, and expected scenarios for each class.

### Extensibility
The design allows for easy adaptation to other modular arithmetic problems or FSM-based computations by implementing new transition functions or states.

## Installation
1. **Clone the repository:**
	```sh
	git clone https://github.com/is-sam/fsm-modulo-three.git
	cd fsm-modulo-three
	```
2. **Install dependencies:**
	Ensure you have [Composer](https://getcomposer.org/) installed, then run:
	```sh
	composer install
	```

## Usage
### Modulo Calculator
In the App.php class, You can use the `ModuloCalculator` class to compute the remainder of a number in a given base and modulus. Default values are: Modulus = 3 and Base = 2 (binary).

Example:
```php
use Issam\FsmModuloThree\ModuloCalculator;

$calculator = new ModuloCalculator(3, 2); // Modulo 3, base 2 (binary)
$result = $calculator->calculate("1101"); // Returns 1 (13 mod 3)
```

### Running the App
You can run the app via `index.php` or by creating your own entry point using the provided classes.

```sh
php index.php
```

## Testing
Comprehensive tests are provided in the `tests/` directory. To run all tests:
```sh
composer test
```

## Folder Structure
- `src/` — Source code (classes, interfaces)
- `tests/` — PHPUnit test files
- `vendor/` — Composer dependencies
- `index.php` — Example entry point
- `composer.json` — Dependency and script configuration

## Extending the Project
To implement other FSM-based calculators, create a new transition function class implementing `TransitionFunctionInterface`, and configure the FSM with your states, alphabet, and transition logic.

