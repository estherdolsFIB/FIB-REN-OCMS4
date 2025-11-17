<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsRatingIslands extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_rating_islands', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('name');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_rating_islands');
    }
}
