<?php

declare(strict_types=1);

namespace App\Tests\Functional\Auth;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class LoginControllerTest extends WebTestCase
{
    public function testLoginWithWrongCredentialsReturns401OrValidationError(): void
    {
        $client = static::createClient();
        $client->request(
            'POST',
            '/api/v1/auth/login',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['email' => 'nonexistent@example.com', 'password' => 'wrong'])
        );

        // Бэк должен вернуть 401 или 422 (ValidationException) — не 500
        $this->assertContains(
            $client->getResponse()->getStatusCode(),
            [401, 422],
            'Login with wrong credentials should return 401 or 422'
        );
    }

    public function testLoginEndpointReturnsJson(): void
    {
        $client = static::createClient();
        $client->request(
            'POST',
            '/api/v1/auth/login',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['email' => 'test@example.com', 'password' => 'password'])
        );

        $this->assertResponseHeaderSame('Content-Type', 'application/json');
        $data = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('success', $data);
    }

    public function testLoginWithEmptyBodyReturnsError(): void
    {
        $client = static::createClient();
        $client->request('POST', '/api/v1/auth/login', [], [], ['CONTENT_TYPE' => 'application/json'], '{}');

        $this->assertNotSame(500, $client->getResponse()->getStatusCode(), 'Empty login body must not cause 500');
    }
}

