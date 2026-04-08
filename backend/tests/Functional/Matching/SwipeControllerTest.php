<?php

declare(strict_types=1);

namespace App\Tests\Functional\Matching;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class SwipeControllerTest extends WebTestCase
{
    public function testSwipeRequiresAuth(): void
    {
        $client = static::createClient();
        $client->request('POST', '/api/v1/discover/swipe');
        $this->assertResponseStatusCodeSame(401);
    }
}

