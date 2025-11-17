<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsRatingResults extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_rating_results', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('form_id');
            $table->integer('user_id');
            $table->integer('category_id');
            $table->integer('island_id');
            $table->integer('ratio_id');
            $table->integer('measure_id');
            $table->decimal('year_1', 18, 8);
            $table->decimal('year_2', 18, 8)->nullable();
            $table->decimal('year_3', 18, 8)->nullable();
            $table->decimal('year_4', 18, 8)->nullable();
            $table->decimal('year_5', 18, 8)->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_rating_results');
    }
}
