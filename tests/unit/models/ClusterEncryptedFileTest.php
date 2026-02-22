<?php

namespace Initbiz\CumulusPlus\Tests\Unit\Models;

use Auth;
use System\Models\File;
use RainLab\User\Models\User;
use Initbiz\CumulusCore\Models\Cluster;
use Initbiz\CumulusCore\Classes\Helpers;
use Initbiz\CumulusCore\Tests\Classes\CumulusTestCase;
use Initbiz\CumulusPlus\Tests\Classes\EncryptableModelWithFile;

class ClusterEncryptedFileTest extends CumulusTestCase
{
    public function testEncryptFile()
    {
        $cluster = new Cluster();
        $cluster->name = 'Company';
        $cluster->slug= 'company';
        $cluster->save();

        $user = new User();
        $user->first_name = 'test';
        $user->email = 'test@test.com';
        $user->password = 'test12345';
        $user->password_confirmation = 'test12345';
        $user->save();
        $user->clusters()->add($cluster);

        $encryptableModel = new EncryptableModelWithFile();
        $encryptableModel->name = 'Company';
        $encryptableModel->slug= 'company';
        $encryptableModel->save();
        $encryptableModel->cluster()->add($cluster);

        $file = new File();
        $file->fromFile(base_path() . '/plugins/initbiz/cumulusplus/tests/assets/initlogo.png');
        $rawContents = $file->getContents();

        Auth::login($user);
        Helpers::setCluster($cluster);

        $encryptableModel->logo()->add($file);
        $encryptableModel->save();

        $this->assertEquals($rawContents, $encryptableModel->logo->getContents());

        Auth::logout($user);

        //TODO
        // $this->assertNotEquals($rawContents, $encryptableModel->logo->getContents());
    }
}
