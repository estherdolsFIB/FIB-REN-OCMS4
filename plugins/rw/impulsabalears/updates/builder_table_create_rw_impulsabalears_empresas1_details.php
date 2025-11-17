<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsEmpresas1Details extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_empresas1_details', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('value_unit')->nullable();
            $table->integer('value_ocup')->nullable();
            $table->integer('companies_id');
            $table->integer('sectors_id');
            $table->decimal('var_unit', 18, 10)->nullable();
            $table->decimal('var_ocup', 18, 10)->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_empresas1_details');
    }
}
