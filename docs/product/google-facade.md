# Product Specification: Google Facade

## Overview
A simplified PHP wrapper for the Google Drive API, designed for beginners. It abstracts the complexity of the official `google/apiclient` and provides a linguistically clear interface.

## Authentication
The package MUST support two main authentication methods through a unified entry point:
1. **Service Account:** Using a JSON key file path or array.
2. **OAuth 2.0:** Using client secrets and access tokens.

### Target Interface
```php
$client = AuthFactory::create([
    'auth_type' => 'service_account', // or 'oauth'
    'credentials' => 'path/to/credentials.json'
]);
```

## Core Drive Operations
The `DriveFacade` class will provide the following methods:

| Method | Description |
| :--- | :--- |
| `uploadFile(string $localPath, string $remoteName, string $folderId = null)` | Uploads a file to Drive. |
| `listFolder(string $folderId = 'root')` | Lists files and folders in a specific directory. |
| `downloadFile(string $fileId, string $localPath)` | Downloads a file from Drive. |
| `deleteFile(string $fileId)` | Moves a file to trash or deletes it. |

## Error Handling
The package should throw descriptive exceptions (e.g., `AuthException`, `DriveOperationException`) with clear messages in English/Vietnamese if configured.
