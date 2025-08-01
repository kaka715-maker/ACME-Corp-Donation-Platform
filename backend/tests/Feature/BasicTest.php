<?php

test('basic test', function () {
    expect(true)->toBeTrue();
});

test('can access application', function () {
    $response = $this->get('/api/health');
    
    $response->assertStatus(200);
}); 