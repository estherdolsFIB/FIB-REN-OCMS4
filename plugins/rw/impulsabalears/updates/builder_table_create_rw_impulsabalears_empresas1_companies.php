<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsEmpresas1Companies extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_empresas1_companies', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('name', 100);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_empresas1_companies');
    }
}
