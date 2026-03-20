<?php

declare(strict_types=1);

namespace Tests\Fixtures\Arch\ToHaveProtectedMethodsBesides\HasAttributedProtectedMethod;

use Tests\Fixtures\Arch\ToHaveProtectedMethodsBesides\Attributes\ExemptedAttribute;

final class HasAttributedProtectedMethodClass
{
    #[ExemptedAttribute]
    protected function protectedMethod(): string
    {
        return 'value';
    }
}
