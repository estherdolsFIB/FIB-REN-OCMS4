<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsIcgsResults extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_icgs_results', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('level');
            $table->string('code');
            $table->string('desc');
            $table->text('definition');
            $table->integer('current_position');
            $table->integer('previous_position');
            $table->decimal('current_score', 18, 10);
            $table->decimal('previous_score', 18, 10);
            $table->decimal('current_performance', 18, 10);
            $table->decimal('previous_performance', 18, 10);
            $table->decimal('current_distance', 18, 10);
            $table->decimal('previous_distance', 18, 10);
            $table->string('leading_code');
            $table->string('leading_region');
            $table->decimal('valor_ind', 18, 10);
            $table->string('pillar_code');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_icgs_results');
    }
}
