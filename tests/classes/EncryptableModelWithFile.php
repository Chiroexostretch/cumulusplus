<?php

namespace Initbiz\CumulusPlus\Tests\Classes;

use Initbiz\CumulusPlus\Models\ClusterEncryptedFile;
use Initbiz\CumulusCore\Tests\Classes\EncryptableModel;

class EncryptableModelWithFile extends EncryptableModel
{
    public $attachOne = [
        'logo' => [ClusterEncryptedFile::class]
    ];
}
