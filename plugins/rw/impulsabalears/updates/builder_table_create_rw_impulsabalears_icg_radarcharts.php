<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsIcgRadarcharts extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_icg_radarcharts', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('country_code');
            $table->string('nuts');
            $table->integer('level')->nullable();
            $table->string('code_icg')->nullable();
            $table->string('desc_icg')->nullable();
            $table->double('current_score', 10, 0)->nullable();
            $table->integer('current_position')->nullable();
            $table->double('current_performance', 10, 0)->nullable();
            $table->integer('order')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_icg_radarcharts');
    }
}
