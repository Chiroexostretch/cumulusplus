<?php

namespace Initbiz\CumulusPlus\Models;

use Response;
use File as FileHelper;
use Initbiz\CumulusPlus\Models\File;
use Initbiz\CumulusCore\Classes\ClusterEncrypter;
use Initbiz\CumulusPlus\Classes\ClusterFileEncrypter;

class ClusterEncryptedFile extends File
{
    /**
     * fromPost creates a file object from a file an uploaded file
     *
     * This is almost the exact copy of the parent but encrypts the contents
     * of the file using cluster encrypter
     *
     * @param Symfony\Component\HttpFoundation\File\UploadedFile $uploadedFile
     */
    public function fromPost($uploadedFile)
    {
        if ($uploadedFile === null) {
            return;
        }

        $encrypter = ClusterEncrypter::instance();
        $this->file_name = $encrypter->encrypt($uploadedFile->getClientOriginalName());
        $this->file_size = $uploadedFile->getSize();
        $this->content_type = $uploadedFile->getMimeType();
        $this->disk_name = $this->getDiskName();

        /*
         * getRealPath() can be empty for some environments (IIS)
         */
        $realPath = empty(trim($uploadedFile->getRealPath()))
            ? $uploadedFile->getPath() . DIRECTORY_SEPARATOR . $uploadedFile->getFileName()
            : $uploadedFile->getRealPath();

        $this->putFile($realPath, $this->disk_name);
        $fileEncrypter = new ClusterFileEncrypter();
        $fileEncrypter->encrypt('uploads/' . $this->getDiskPath());
        FileHelper::move($this->getLocalPath() . '.enc', $this->getLocalPath());

        return $this;
    }

    /**
     * Get raw output steamed directly from encrypted file
     *
     * @param string $disposition
     * @param boolean $returnResponse
     * @return Response
     */
    public function output($disposition = 'inline', $returnResponse = false)
    {
        $headers = [
            'Content-type'        => $this->getContentType(),
            'Content-Disposition' => $disposition . '; filename="' . $this->getFilename() . '"',
            'Cache-Control'       => 'private, no-store, no-cache, must-revalidate, pre-check=0, post-check=0, max-age=0',
            'Accept-Ranges'       => 'bytes',
            'Content-Length'      => $this->file_size,
        ];

        return Response::streamDownload(function () {
            $fileEncrypter = new ClusterFileEncrypter();
            $fileEncrypter->streamDecrypt('uploads/' . $this->getDiskPath());
        }, $this->getFilename(), $headers);
    }

    /**
     * getFilename returns the file name without path
     */
    public function getFilename()
    {
        $encrypter = ClusterEncrypter::instance();
        return $encrypter->decrypt(parent::getFilename());
    }
}
