<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsEmpresas2Rankings extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_empresas2_rankings', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('clasificationsgroups_id');
            $table->integer('rate_id');
            $table->decimal('emp_micro', 18, 10);
            $table->decimal('emp_resta', 18, 10);
            $table->decimal('tasa_micro', 18, 10);
            $table->decimal('tasa_resta', 18, 10);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_empresas2_rankings');
    }
}
