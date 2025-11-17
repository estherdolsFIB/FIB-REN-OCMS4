<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsEmpresaClasifications extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_empresa_clasifications', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('name', 80);
            $table->integer('clasificationsgroups_id');
            $table->integer('type')->nullable();
            $table->integer('color')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_empresa_clasifications');
    }
}
