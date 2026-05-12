<?php

namespace Yisus\GoogleFacade\Facades;

/**
 * @method static string uploadFile(string $localPath, string $remoteName, string $folderId = null)
 * @method static array listFolder(string $folderId = 'root')
 * @method static void downloadFile(string $fileId, string $localPath)
 * @method static void deleteFile(string $fileId)
 */
class Drive extends Facade
{
    // The base Facade class handles the magic __callStatic logic.
}
