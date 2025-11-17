<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsIcgResults extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_icg_results', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('level');
            $table->string('code');
            $table->string('desc');
            $table->text('definition')->nullable();
            $table->decimal('current_position', 18, 10)->nullable();
            $table->decimal('previous_position', 18, 10)->nullable();
            $table->decimal('current_score', 18, 10)->nullable();
            $table->decimal('previous_score', 18, 10)->nullable();
            $table->decimal('current_performance', 18, 10)->nullable();
            $table->decimal('previous_performance', 18, 10)->nullable();
            $table->decimal('current_distance', 18, 10)->nullable();
            $table->decimal('previous_distance', 18, 10)->nullable();
            $table->string('leading_code')->nullable();
            $table->string('leading_region')->nullable();
            $table->decimal('valor_ind', 18, 10)->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_icg_results');
    }
}
