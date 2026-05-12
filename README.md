# Google  Facade (Beginner Friendly)

Easily connect and interact with the Google API using PHP. This package wraps the complex `google/apiclient` into simple, intuitive commands, supporting both object-oriented and Laravel-style static calls.

## Installation

```bash
composer require yisus-vault/google-facade
```

## Usage

### 1. Setup (One-time)

Initialize the client once at the start of your application (e.g., in a ServiceProvider or config file).

```php
use Yisus\GoogleFacade\Auth\ClientManager;

ClientManager::create([
    'auth_type' => 'service_account',
    'credentials' => __DIR__ . '/credentials.json'
]);
```

### 2. Use it Anywhere (Laravel-style Static Call)

Once initialized, you can call `Drive` methods statically from anywhere in your code.

```php
use Yisus\GoogleFacade\Facades\Drive;

// Upload
$fileId = Drive::uploadFile('path/to/local/file.jpg', 'My Image.jpg');

// List
$files = Drive::listFolder('root');

// Download
Drive::downloadFile('file_id', 'local.jpg');
```

### 3. Standard Object-Oriented Usage

If you prefer instances or need multiple clients:

```php
use Yisus\GoogleFacade\Auth\ClientManager;
use Yisus\GoogleFacade\Drive\DriveFacade;

$client = ClientManager::create([...]);
$drive = new DriveFacade($client);

$drive->uploadFile(...);
```

## Contributing
This project is part of the [Yisus Vault](https://github.com/yisus-vault) ecosystem.
