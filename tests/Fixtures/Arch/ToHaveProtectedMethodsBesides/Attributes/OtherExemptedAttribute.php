<?php

declare(strict_types=1);

namespace Tests\Fixtures\Arch\ToHaveProtectedMethodsBesides\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD)]
class OtherExemptedAttribute {}
