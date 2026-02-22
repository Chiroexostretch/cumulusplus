<?php

namespace Initbiz\CumulusCore\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class ChangeFilenameColumnType extends Migration
{
    public function up()
    {
        Schema::table('system_files', function ($table) {
            $table->mediumText('file_name')->change();
        });
    }

    public function down()
    {
        Schema::table('system_files', function ($table) {
            $table->string('file_name')->change();
        });
    }
}
