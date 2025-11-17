<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsRatingMeasures extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_rating_measures', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('name');
            $table->integer('min_treb');
            $table->integer('max_treb');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_rating_measures');
    }
}
