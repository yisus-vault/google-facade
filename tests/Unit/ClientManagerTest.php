<?php

namespace Yisus\GoogleFacade\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Yisus\GoogleFacade\Auth\ClientManager;
use Google\Client;

class ClientManagerTest extends TestCase
{
    public function testCreateWithMissingCredentialsThrowsException()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage("Credentials are required to create a Google Client.");
        
        ClientManager::create(['auth_type' => 'service_account']);
    }

    public function testCreateWithServiceAccountConfig()
    {
        // We use a dummy array to avoid file_exists check for path strings
        $credentials = [
            'type' => 'service_account',
            'project_id' => 'test-project',
            // ... other fields
        ];

        $client = ClientManager::create([
            'auth_type' => 'service_account',
            'credentials' => $credentials
        ]);

        $this->assertInstanceOf(Client::class, $client);
    }
}
