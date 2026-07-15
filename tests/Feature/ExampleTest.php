<?php

test('guests are redirected from home to login', function () {
    $response = $this->get(route('home'));

    $response->assertRedirectToRoute('login');
});
