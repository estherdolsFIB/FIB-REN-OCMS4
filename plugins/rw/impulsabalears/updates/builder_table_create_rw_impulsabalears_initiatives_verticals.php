<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsInitiativesVerticals extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_initiatives_verticals', function($table)
        {
            $table->increments('id')->unsigned();
            $table->integer('init_id');
            $table->string('name', 80);
            $table->string('description', 80);
            $table->integer('active');
            $table->integer('order');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_initiatives_verticals');
    }
}
