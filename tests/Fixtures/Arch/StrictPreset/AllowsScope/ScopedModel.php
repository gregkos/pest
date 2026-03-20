<?php

declare(strict_types=1);

namespace Tests\Fixtures\Arch\StrictPreset\AllowsScope;

use Illuminate\Database\Eloquent\Attributes\Scope;

final class ScopedModel
{
    #[Scope]
    protected function active(): void
    {
    }
}
