<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsEspecializacionDetails extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_especializacion_details', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('id_island');
            $table->integer('id_municipality')->nullable();
            $table->integer('id_sector')->nullable();
            $table->integer('id_subsector')->nullable();
            $table->integer('id_branch')->nullable();
            $table->decimal('vab', 38, 20)->nullable();
            $table->decimal('ocupation', 38, 20)->nullable();
            $table->decimal('companies', 38, 20)->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_especializacion_details');
    }
}
