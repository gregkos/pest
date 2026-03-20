<?php

use Pest\Arch\Exceptions\ArchExpectationFailedException;
use Pest\ArchPresets\Strict;
use Tests\Fixtures\Arch\ToHaveProtectedMethodsBesides\Attributes\ExemptedAttribute;
use Tests\Fixtures\Arch\ToHaveProtectedMethodsBesides\Attributes\OtherExemptedAttribute;
use Tests\Fixtures\Arch\ToHaveProtectedMethodsBesides\HasAttributedProtectedMethod\HasAttributedProtectedMethodClass;
use Tests\Fixtures\Arch\ToHaveProtectedMethodsBesides\HasOrdinaryProtectedMethod\HasOrdinaryProtectedMethodClass;
use Tests\Fixtures\Arch\ToHavePublicMethodsBesides\UserController;

test('pass', function () {
    expect(UserController::class)->not->toHaveProtectedMethodsBesides(['protectedMethod']);
});

test('failures', function () {
    expect(HasOrdinaryProtectedMethodClass::class)->not->toHaveProtectedMethods();
})->throws(ArchExpectationFailedException::class);

test('passes when ignoring methods with an allowed attribute', function () {
    expect(HasAttributedProtectedMethodClass::class)
        ->not
        ->toHaveProtectedMethodsBesides([], ExemptedAttribute::class);
});

test('fails for attributed protected methods without an allowlist', function () {
    expect(HasAttributedProtectedMethodClass::class)->not->toHaveProtectedMethods();
})->throws(ArchExpectationFailedException::class);

test('supports multiple attribute class names in the allowlist', function () {
    expect(HasAttributedProtectedMethodClass::class)
        ->not
        ->toHaveProtectedMethodsBesides([], [
            OtherExemptedAttribute::class,
            ExemptedAttribute::class,
        ]);
});

test('strict preset allows protected laravel scope methods', function () {
    $preset = new Strict([
        'Tests\\Fixtures\\Arch\\StrictPreset\\AllowsScope',
    ]);

    $preset->execute();
    $preset->ignoring(['usleep']);

    unset($preset);
});

test('strict preset fails for ordinary protected methods', function () {
    $preset = new Strict([
        'Tests\\Fixtures\\Arch\\StrictPreset\\HasProtectedMethod',
    ]);

    $preset->execute();
    $preset->ignoring(['usleep']);

    unset($preset);
})->throws(ArchExpectationFailedException::class);
