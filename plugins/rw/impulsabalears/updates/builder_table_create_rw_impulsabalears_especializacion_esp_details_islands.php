<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsEspecializacionEspDetailsIslands extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_especializacion_esp_details_islands', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('id_island')->nullable();
            $table->integer('id_sectors_balears');
            $table->decimal('ind_esp', 30, 20);
            $table->decimal('ind_esp_2022', 30, 20);
            $table->decimal('pes', 30, 20);
            $table->decimal('pes_2022', 30, 20);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_especializacion_esp_details_islands');
    }
}
