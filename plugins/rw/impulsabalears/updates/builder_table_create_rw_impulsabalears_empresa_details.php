<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsEmpresaDetails extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_empresa_details', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->decimal('value', 18, 10);
            $table->string('unit', 191);
            $table->integer('ratios_id')->nullable();
            $table->integer('clasifications_id')->nullable();
            $table->decimal('year2', 18, 10)->nullable();
            $table->decimal('year3', 18, 10)->nullable();
            $table->decimal('year4', 18, 10)->nullable();
            $table->decimal('year5', 18, 10)->nullable();
            $table->decimal('year6', 18, 10)->nullable();
            $table->decimal('areaaspa', 18, 10);
            $table->integer('numdec');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_empresa_details');
    }
}
