<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsIcgRankings extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_icg_rankings', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('country_code');
            $table->string('country_desc');
            $table->string('nuts', 10);
            $table->string('region');
            $table->integer('level');
            $table->string('code_icg', 10)->nullable();
            $table->string('desc_icg');
            $table->double('current_score', 10, 0);
            $table->double('previous_score', 10, 0);
            $table->double('current_position', 10, 0);
            $table->double('previous_position', 10, 0);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_icg_rankings');
    }
}
