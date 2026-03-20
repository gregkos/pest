<?php

use Pest\Plugin;

require_once __DIR__.'/Fixtures/Laravel/Illuminate/Database/Eloquent/Attributes/Scope.php';

trait PluginTrait
{
    public function assertPluginTraitGotRegistered(): void
    {
        $this->assertTrue(true);
    }
}

trait SecondPluginTrait
{
    public function assertSecondPluginTraitGotRegistered(): void
    {
        $this->assertTrue(true);
    }
}

Plugin::uses(PluginTrait::class);
Plugin::uses(SecondPluginTrait::class);

function _assertThat()
{
    expect(true)->toBeTrue();
}
