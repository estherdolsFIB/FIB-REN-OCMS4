<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsRatingRatios extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_rating_ratios', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('num_calc');
            $table->string('name');
            $table->string('definition', 500);
            $table->integer('format')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_rating_ratios');
    }
}
