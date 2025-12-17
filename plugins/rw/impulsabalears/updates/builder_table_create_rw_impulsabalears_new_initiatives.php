<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsNewInitiatives extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_new_initiatives', function($table)
        {
            $table->increments('id')->unsigned();
            $table->string('name', 80);
            $table->string('slug', 80);
            $table->string('home_desc', 80);
            $table->string('description', 80);
            $table->integer('color');
            $table->string('partial_banner', 80);
            $table->integer('order');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_new_initiatives');
    }
}
