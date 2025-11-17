<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsIcgsRankings extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_icgs_rankings', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('country_code');
            $table->string('nuts');
            $table->integer('level');
            $table->string('code_icg');
            $table->string('desc_icg')->nullable();
            $table->double('current_score', 10, 0);
            $table->double('previous_score', 10, 0);
            $table->integer('current_position');
            $table->integer('previous_position');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_icgs_rankings');
    }
}
