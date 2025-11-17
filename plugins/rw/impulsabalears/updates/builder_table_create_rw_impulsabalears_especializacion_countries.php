<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsEspecializacionCountries extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_especializacion_countries', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('nuts', 10);
            $table->string('desc', 80);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_especializacion_countries');
    }
}
