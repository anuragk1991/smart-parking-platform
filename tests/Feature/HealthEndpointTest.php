<?php

namespace Tests\Feature;

use Tests\TestCase;

class HealthEndpointTest extends TestCase
{
    public function test_health_endpoint_returns_service_status(): void
    {
        $response = $this->getJson('/api/health');

        $response
            ->assertOk()
            ->assertJson([
                'status' => 'ok',
                'service' => 'smart-parking-platform',
            ]);
    }

    public function test_framework_health_route_is_available(): void
    {
        $this->get('/up')->assertOk();
    }
}
