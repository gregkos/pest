<?php

declare(strict_types=1);

namespace Tests\Fixtures\Arch\StrictPreset\HasProtectedMethod;

final class ModelWithProtectedMethod
{
    protected function active(): void
    {
    }
}
