<?php

test('the welcome page renders', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSee(config('app.name'));
});
