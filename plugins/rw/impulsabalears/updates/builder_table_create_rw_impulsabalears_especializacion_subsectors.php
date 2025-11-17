<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsEspecializacionSubsectors extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_especializacion_subsectors', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('id_sector');
            $table->string('subsector', 100);
            $table->integer('has_branch')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_especializacion_subsectors');
    }
}
