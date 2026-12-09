<?php

declare(strict_types=1);

it('does not register a nonexistent package Blade view directory', function (): void {
    expect(app('view.finder')->getHints())->not->toHaveKey('filament-astrotomic');
});

it('can cache Blade views with the package installed', function (): void {
    $this->artisan('view:cache')->assertSuccessful();
    $this->artisan('view:clear')->assertSuccessful();
});
