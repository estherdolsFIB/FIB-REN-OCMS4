<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsIdtSpainResults extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_idt_spain_results', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('level');
            $table->string('code');
            $table->string('nuts');
            $table->integer('current_position')->nullable();
            $table->integer('previous_position')->nullable();
            $table->decimal('current_score', 18, 10)->nullable();
            $table->decimal('previous_score', 18, 10)->nullable();
            $table->decimal('current_performance', 18, 10)->nullable();
            $table->decimal('previous_performance', 18, 10)->nullable();
            $table->decimal('current_distance', 18, 10)->nullable();
            $table->decimal('previous_distance', 18, 10)->nullable();
            $table->string('leading_code')->nullable();
            $table->string('valor_ind')->nullable();
            $table->string('pillar_code')->nullable();
            $table->integer('results_unit_id')->nullable();
            $table->string('leading_country_code')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_idt_spain_results');
    }
}
