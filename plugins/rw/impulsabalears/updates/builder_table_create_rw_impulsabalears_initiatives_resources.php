<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsInitiativesResources extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_initiatives_resources', function($table)
        {
            $table->increments('id')->unsigned();
            $table->integer('vertical_id');
            $table->string('image', 80);
            $table->string('type', 80);
            $table->string('title', 80);
            $table->string('url', 80);
            $table->string('desc', 80);
            $table->boolean('featured');
            $table->integer('order')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_initiatives_resources');
    }
}
