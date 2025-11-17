<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsEspecializacionEspDetailsMunicipalities extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_especializacion_esp_details_municipalities', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('id_municipality');
            $table->integer('id_sector_balear');
            $table->decimal('ind_esp', 30, 20);
            $table->decimal('ind_esp_2022', 30, 20);
            $table->decimal('pes', 30, 20);
            $table->decimal('pes_2022', 30, 20);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_especializacion_esp_details_municipalities');
    }
}
