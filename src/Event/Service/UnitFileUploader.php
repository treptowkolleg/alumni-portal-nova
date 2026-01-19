<?php

namespace App\Event\Service;

use App\Event\Entity\UnitFile;
use League\Flysystem\FilesystemOperator;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class UnitFileUploader
{

    private FilesystemOperator $filesystem;

    public function __construct(FilesystemOperator $unitFilesStorage)
    {
        $this->filesystem = $unitFilesStorage;
    }

    public function upload(UnitFile $unitFile, UploadedFile $file): void
    {
        $filename = uniqid() . '_' . $file->getClientOriginalName();
        $stream = fopen($file->getRealPath(), 'rb');

        $this->filesystem->writeStream($filename, $stream);

        if (is_resource($stream)) {
            fclose($stream);
        }

        $unitFile->setFilename($file->getClientOriginalName());
        $unitFile->setPath($filename);
        $unitFile->setMimeType($file->getMimeType());
        $unitFile->setSize($file->getSize());
    }

}