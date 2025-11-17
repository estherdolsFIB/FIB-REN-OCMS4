<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsEspecializacionMunicipalities extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_especializacion_municipalities', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('id_island');
            $table->string('municipality', 80);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_especializacion_municipalities');
    }
}
