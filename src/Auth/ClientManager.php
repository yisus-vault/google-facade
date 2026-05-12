<?php

namespace Yisus\GoogleFacade\Auth;

use Google\Client;
use Yisus\GoogleFacade\Drive\DriveFacade;
use Yisus\GoogleFacade\Facades\Drive;
use Exception;

class ClientManager
{
    /**
     * Creates a configured Google Client and initializes Facades.
     *
     * @param array $config Configuration containing auth_type and credentials.
     * @return Client
     * @throws Exception
     */
    public static function create(array $config): Client
    {
        $client = new Client();
        $authType = $config['auth_type'] ?? 'service_account';
        $credentials = $config['credentials'] ?? null;

        if (!$credentials) {
            throw new Exception("Credentials are required to create a Google Client.");
        }

        if ($authType === 'service_account') {
            if (is_string($credentials) && file_exists($credentials)) {
                $client->setAuthConfig($credentials);
            } elseif (is_array($credentials)) {
                $client->setAuthConfig($credentials);
            } else {
                throw new Exception("Invalid service account credentials provided.");
            }
        } elseif ($authType === 'oauth') {
            $client->setAuthConfig($credentials);
        } else {
            throw new Exception("Unsupported authentication type: {$authType}");
        }

        $client->addScope(\Google_Service_Drive::DRIVE);
        $client->setAccessType('offline');

        // Initialize Facades automatically for a better user experience
        Drive::setResolvedInstance(new DriveFacade($client));

        return $client;
    }
}
