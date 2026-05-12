<?php

namespace Yisus\GoogleFacade\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Yisus\GoogleFacade\Auth\ClientManager;
use Yisus\GoogleFacade\Facades\Drive;
use Exception;

class FacadeTest extends TestCase
{
    public function testFacadeThrowsExceptionIfNotInitialized()
    {
        // Reset state if needed (static property)
        $reflector = new \ReflectionClass(Drive::class);
        $property = $reflector->getParentClass()->getProperty('resolvedInstance');
        $property->setAccessible(true);
        $property->setValue(null, null);

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Facade instance not resolved.");
        
        Drive::listFolder();
    }

    public function testFacadeWorksAfterClientManagerCreate()
    {
        $credentials = [
            'type' => 'service_account',
            'project_id' => 'test-project',
        ];

        ClientManager::create([
            'auth_type' => 'service_account',
            'credentials' => $credentials
        ]);

        // This should not throw an exception now, even if Google API fails later, 
        // the proxy logic is validated if it reaches the service.
        try {
            Drive::listFolder();
        } catch (Exception $e) {
            // We expect a Google API error if credentials are fake, 
            // but not the "Facade instance not resolved" error.
            $this->assertStringNotContainsString("Facade instance not resolved", $e->getMessage());
        }
    }
}
