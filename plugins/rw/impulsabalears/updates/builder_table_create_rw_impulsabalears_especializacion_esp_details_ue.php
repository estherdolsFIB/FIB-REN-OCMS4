<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsEspecializacionEspDetailsUe extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_especializacion_esp_details_ue', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('id_sector_ue');
            $table->decimal('ind_esp', 30, 20);
            $table->decimal('ind_esp_2022', 30, 20);
            $table->decimal('pes', 30, 20);
            $table->decimal('pes_2022', 30, 20);
            $table->string('nuts', 50);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_especializacion_esp_details_ue');
    }
}
