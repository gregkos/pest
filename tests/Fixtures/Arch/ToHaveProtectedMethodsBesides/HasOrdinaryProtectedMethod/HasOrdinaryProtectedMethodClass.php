<?php

declare(strict_types=1);

namespace Tests\Fixtures\Arch\ToHaveProtectedMethodsBesides\HasOrdinaryProtectedMethod;

final class HasOrdinaryProtectedMethodClass
{
    protected function protectedMethod(): string
    {
        return 'value';
    }
}
