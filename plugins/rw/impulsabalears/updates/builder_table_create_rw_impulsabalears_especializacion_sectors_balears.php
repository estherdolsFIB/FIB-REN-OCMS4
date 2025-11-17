<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsEspecializacionSectorsBalears extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_especializacion_sectors_balears', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('id_sector');
            $table->integer('id_subsector')->nullable();
            $table->string('description', 80);
            $table->string('section', 10)->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_especializacion_sectors_balears');
    }
}
