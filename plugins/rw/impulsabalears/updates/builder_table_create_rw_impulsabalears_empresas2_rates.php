<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsEmpresas2Rates extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_empresas2_rates', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('name');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_empresas2_rates');
    }
}
