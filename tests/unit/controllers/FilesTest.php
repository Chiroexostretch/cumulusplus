<?php

namespace Initbiz\CumulusPlus\Tests\Controllers;

use Auth;
use Schema;
use Storage;
use RainLab\User\Models\User;
use Initbiz\CumulusPlus\Models\File;
use Initbiz\CumulusCore\Models\Cluster;
use Initbiz\CumulusCore\Classes\Helpers;
use Initbiz\CumulusPlus\Controllers\Files;
use Initbiz\CumulusPlus\Tests\Classes\Test;
use Initbiz\InitDry\Tests\Classes\FullPluginTestCase;

class FilesTest extends FullPluginTestCase
{
    public function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        Schema::create('initbiz_cumuluscore_tests', function ($table) {
            $table->increments('id')->unsigned();
            $table->string('name');
            $table->integer('cluster_id')->unsigned()->nullable();
            $table->timestamps();
        });
    }

    public function testGet()
    {
        $cluster = new Cluster();
        $cluster->name = 'Company';
        $cluster->slug = 'company';
        $cluster->save();

        $secondCluster = new Cluster();
        $secondCluster->name = 'Second Company';
        $secondCluster->slug = 'Second company';
        $secondCluster->save();

        $user = new User();
        $user->first_name = 'test';
        $user->email = 'test@test.test';
        $user->password = 'test12345';
        $user->password_confirmation = 'test12345';
        $user->save();
        $user->clusters()->add($cluster);

        $filesController = new Files();

        $file = new File();
        $file->disk_name = 'qwertyzaqwsx.png';
        $file->file_name = 'testfile.png';
        $file->file_size = 2048;
        $file->content_type = 'image/png';
        $file->is_public = 0;
        $file->save();

        $testModel = new Test();
        $testModel->name = 'test';
        $testModel->cluster_id = $secondCluster->id;
        $testModel->save();
        $testModel->photos()->add($file);

        Auth::login($user);
        Helpers::setCluster($cluster);

        $this->expectExceptionMessage("Cannot download file");

        $filesController->get($filesController->getUniqueCode($file));

        $testModel->cluster_id = $cluster->id;
        $testModel->save();

        $this->assertNotNull($filesController->get($filesController->getUniqueCode($file)));
    }

    public function testThumb()
    {
        $cluster = new Cluster();
        $cluster->name = 'Company';
        $cluster->slug = 'company';
        $cluster->save();

        $secondCluster = new Cluster();
        $secondCluster->name = 'Second Company';
        $secondCluster->slug = 'Second company';
        $secondCluster->save();

        $user = new User();
        $user->first_name = 'test';
        $user->email = 'test@test.test';
        $user->password = 'test12345';
        $user->password_confirmation = 'test12345';
        $user->save();
        $user->clusters()->add($cluster);

        $filesController = new Files();

        $file = new File();
        $file->disk_name = 'qwertyzaqwsx.png';
        $file->file_name = 'testfile.png';
        $file->file_size = 2048;
        $file->content_type = 'image/png';
        $file->is_public = 0;
        $file->save();

        $testModel = new Test();
        $testModel->name = 'test';
        $testModel->cluster_id = $secondCluster->id;
        $testModel->save();
        $testModel->photos()->add($file);

        Auth::login($user);
        Helpers::setCluster($cluster);

        $this->expectExceptionMessage("Cannot get thumb");

        $filesController->thumb($filesController->getUniqueCode($file));

        $testModel->cluster_id = $cluster->id;
        $testModel->save();

        $this->assertNotNull($filesController->thumb($filesController->getUniqueCode($file)));
    }
}
