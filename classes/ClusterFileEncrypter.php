<?php

namespace Initbiz\CumulusPlus\Classes;

use Config;
use Initbiz\FileVault\FileVault;
use Initbiz\CumulusCore\Classes\Helpers;
use Initbiz\CumulusCore\Classes\ClusterKey;
use Initbiz\CumulusPlus\Classes\Exceptions\CannotUseClusterFileEncrypterException;

/**
 * Cluster file encrypter
 */
class ClusterFileEncrypter extends FileVault
{
    public function __construct($cluster = null)
    {
        if (is_null($cluster)) {
            $cluster = Helpers::getCluster();
        }

        if (is_null($cluster)) {
            throw new CannotUseClusterFileEncrypterException();
        }

        $this->disk = Config::get('filesystems.default');
        $this->key = ClusterKey::getBin($cluster->slug);
        $this->cipher = Config::get('initbiz.cumuluscore::encryption.cipher');
    }
}
