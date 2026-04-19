<?php

declare(strict_types=1);

namespace App\Tests\Functional\Pet;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class CreatePetControllerTest extends WebTestCase
{
    public function testCreatePetRequiresAuth(): void
    {
        $client = static::createClient();
        $client->request('POST', '/api/v1/pets', [], [], ['CONTENT_TYPE' => 'application/json'],
            json_encode(['name' => 'Rex', 'species' => 'dog', 'breed' => 'Lab', 'gender' => 'male', 'age_months' => 12])
        );
        $this->assertResponseStatusCodeSame(401);
    }
}

