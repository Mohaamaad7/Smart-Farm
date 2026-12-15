<?php

declare(strict_types=1);

use App\Support\Identity\LoginIdentifier;

it('resolves the login column from a single identifier', function (string $input, string $column, string $value): void {
    $id = LoginIdentifier::resolve($input);

    expect($id->column)->toBe($column)->and($id->value)->toBe($value);
})->with([
    'email' => ['Owner@Farm.COM ', 'email', 'owner@farm.com'],
    'username' => [' Ahmed.Farm', 'username', 'ahmed.farm'],
    'local mobile' => ['0100 123-4567', 'phone', '01001234567'],
    'international mobile' => ['+20 100 123 4567', 'phone', '+201001234567'],
    'arabic digits' => ['٠١٠٠١٢٣٤٥٦٧', 'phone', '01001234567'],
    'short number is a username' => ['1234', 'username', '1234'],
]);
