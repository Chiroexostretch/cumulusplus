<?php

namespace Initbiz\CumulusPlus\Controllers;

use App;
use Event;
use Backend;
use Backend\Controllers\Files as BackendFiles;

class Files extends BackendFiles
{
    protected $publicActions = ['get', 'thumb'];

    /**
     * The same as parent but checks if cluster can download the file
     */
    public function get($code = null)
    {
        $response = parent::get($code);

        $file = $this->findFileObject($code);

        $parentModel = $file->attachment;

        $can = false;

        try {
            $can = $parentModel->clusterCanManage();
        } catch (\Exception $e) {
            trace_log($e);
        }

        Event::fire('initbiz.cumulusplus.canSeeFile', [$file, &$can]);

        if ($can) {
            return $response;
        }

        App::abort(403, 'Cannot download file');
    }

    /**
     * The same as parent but checks if cluster can download the file
     */
    public function thumb($code = null, $width = 100, $height = 100, $mode = 'auto', $extension = 'auto')
    {
        $response = parent::thumb($code, $width, $height, $mode, $extension);

        $file = $this->findFileObject($code);

        $parentModel = $file->attachment;

        $can = false;

        try {
            $can = $parentModel->clusterCanManage();
        } catch (\Exception $e) {
            trace_log($e);
        }

        if ($can) {
            return $response;
        }

        App::abort(403, 'Cannot get thumb');
    }

    /**
     * {@inheritDoc}
     */
    public static function getDownloadUrl($file)
    {
        $url = static::getTemporaryUrl($file);

        if (!empty($url)) {
            return $url;
        } else {
            return Backend::url('initbiz/cumulusplus/files/get/' . self::getUniqueCode($file));
        }
    }

    /**
     * getTemporaryUrl is overwritten for encrypted files controller
     *
     * @param System|Models\File $file
     * @param string|null $path Optional, defaults to the getDiskPath() of the file
     * @return string|null
     */
    protected static function getTemporaryUrl($file, $path = null)
    {
        // Get the disk and adapter used
        $url = null;
        $disk = $file->getDisk();
        $adapter = $disk->getAdapter();

        return $url;
    }
}
