<?php

declare(strict_types=1);

namespace App\Tests\Functional\Chat;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class SendMessageControllerTest extends WebTestCase
{
    public function testSendMessageRequiresAuth(): void
    {
        $client = static::createClient();
        $client->request('POST', '/api/v1/conversations/some-id/messages');
        $this->assertResponseStatusCodeSame(401);
    }
}

