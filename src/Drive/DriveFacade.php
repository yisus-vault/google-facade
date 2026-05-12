<?php

declare(strict_types = 1);

namespace Yisus\GoogleFacade\Drive;

use Google\Client;
use Google_Service_Drive;
use Google_Service_Drive_DriveFile;
use Exception;

class DriveFacade
{
    private Google_Service_Drive $service;

    public function __construct(Client $client)
    {
        $this->service = new Google_Service_Drive($client);
    }

    /**
     * Uploads a file to Google Drive.
     *
     * @param string $localPath Path to the local file.
     * @param string $remoteName Name of the file on Drive.
     * @param string|null $folderId Target folder ID.
     * @return string The ID of the uploaded file.
     * @throws Exception
     */
    public function uploadFile(string $localPath, string $remoteName, string $folderId = null): string
    {
        if (!file_exists($localPath)) {
            throw new Exception("Local file does not exist: {$localPath}");
        }

        $fileMetadata = new Google_Service_Drive_DriveFile([
            'name' => $remoteName
        ]);

        if ($folderId) {
            $fileMetadata->setParents([$folderId]);
        }

        $content = file_get_contents($localPath);
        $file = $this->service->files->create($fileMetadata, [
            'data' => $content,
            'mimeType' => mime_content_type($localPath),
            'uploadType' => 'multipart',
            'fields' => 'id'
        ]);

        return $file->id;
    }

    /**
     * Lists files and folders in a specific directory.
     *
     * @param string $folderId
     * @return array
     */
    public function listFolder(string $folderId = 'root'): array
    {
        $optParams = [
            'q' => "'{$folderId}' in parents and trashed = false",
            'fields' => 'files(id, name, mimeType)'
        ];

        $results = $this->service->files->listFiles($optParams);
        $files = [];

        foreach ($results->getFiles() as $file) {
            $files[] = [
                'id' => $file->id,
                'name' => $file->name,
                'type' => $file->mimeType
            ];
        }

        return $files;
    }

    /**
     * Downloads a file from Drive.
     *
     * @param string $fileId
     * @param string $localPath
     * @throws Exception
     */
    public function downloadFile(string $fileId, string $localPath): void
    {
        $response = $this->service->files->get($fileId, ['alt' => 'media']);
        $content = $response->getBody()->getContents();

        if (file_put_contents($localPath, $content) === false) {
            throw new Exception("Failed to save downloaded file to: {$localPath}");
        }
    }

    /**
     * Deletes (trashes) a file.
     *
     * @param string $fileId
     */
    public function deleteFile(string $fileId): void
    {
        $this->service->files->update($fileId, new Google_Service_Drive_DriveFile(['trashed' => true]));
    }
}
