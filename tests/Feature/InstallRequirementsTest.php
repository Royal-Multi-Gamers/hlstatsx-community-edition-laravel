<?php

it('shows the requirements check as the first install page', function () {
    config(['app.installed' => false]);

    $this->get('/install')
        ->assertOk()
        ->assertSee('Prérequis')
        ->assertSee('Extension PHP pdo_mysql')
        ->assertSee('.env accessible en écriture');
});

it('hides the requirements check once installed', function () {
    config(['app.installed' => true]);

    $this->get('/install')->assertNotFound();
});
