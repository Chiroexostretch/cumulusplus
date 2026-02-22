<?php namespace Initbiz\CumulusPlus\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

class CreateUserPreferencesTable extends Migration
{
    public function up()
    {
        Schema::create('initbiz_cumulusplus_user_preferences', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->integer('user_id')->unsigned();
            $table->integer('cluster_id')->unsigned()->nullable();
            $table->string('item');
            $table->mediumText('value')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('initbiz_cumulusplus_user_preferences');
    }
}
