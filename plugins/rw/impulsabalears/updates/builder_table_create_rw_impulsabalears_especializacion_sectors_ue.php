<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsEspecializacionSectorsUe extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_especializacion_sectors_ue', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('id_sector');
            $table->integer('id_subsector')->nullable();
            $table->string('des', 200);
            $table->string('section', 191)->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_especializacion_sectors_ue');
    }
}
