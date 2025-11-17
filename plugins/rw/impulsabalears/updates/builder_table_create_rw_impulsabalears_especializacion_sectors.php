<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsEspecializacionSectors extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_especializacion_sectors', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('sector', 100);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_especializacion_sectors');
    }
}
