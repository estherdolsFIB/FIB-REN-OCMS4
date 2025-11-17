<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsRatingCalcs extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_rating_calcs', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('num_calc');
            $table->integer('ratio_id')->nullable();
            $table->integer('category_id')->nullable();
            $table->integer('island_id')->nullable();
            $table->integer('measure_id')->nullable();
            $table->decimal('year_1', 18, 8);
            $table->decimal('year_2', 18, 8);
            $table->decimal('year_3', 18, 8);
            $table->decimal('year_4', 18, 8);
            $table->decimal('year_5', 18, 8);
            $table->decimal('rati_q1', 18, 8);
            $table->decimal('rati_q11', 18, 8);
            $table->decimal('rati_q12', 18, 8);
            $table->decimal('rati_q13', 18, 8);
            $table->decimal('rati_q14', 18, 8);
            $table->decimal('rati_q2', 18, 8);
            $table->decimal('rati_q21', 18, 8);
            $table->decimal('rati_q22', 18, 8);
            $table->decimal('rati_q23', 18, 8);
            $table->decimal('rati_q24', 18, 8);
            $table->decimal('rati_q3', 18, 8);
            $table->decimal('rati_q31', 18, 8);
            $table->decimal('rati_q32', 18, 8);
            $table->decimal('rati_q33', 18, 8);
            $table->decimal('rati_q34', 18, 8);
            $table->decimal('rati_q4', 18, 8);
            $table->decimal('rati_q41', 18, 8);
            $table->decimal('rati_q42', 18, 8);
            $table->decimal('rati_q43', 18, 8);
            $table->decimal('rati_q44', 18, 8);
            $table->decimal('rati_q5', 18, 8);
            $table->integer('year');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_rating_calcs');
    }
}
