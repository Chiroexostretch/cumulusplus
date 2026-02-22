<?php namespace Initbiz\CumulusPlus\Models;

use System\Models\File as SystemFile;
use Initbiz\CumulusPlus\Controllers\Files;

class File extends SystemFile
{
    /**
     * {@inheritDoc}
     */
    public function getPath($fileName = null)
    {
        $url = '';
        if (!$this->isPublic() && class_exists(Files::class)) {
            $url = Files::getDownloadUrl($this);
        } else {
            $url = parent::getPath($fileName);
        }

        return $url;
    }
}
