<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsInitInterventions extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_init_interventions', function($table)
        {
            $table->engine = 'InnoDB';
            $table->integer('init_id')->unsigned();
            $table->integer('interv_id')->unsigned();
            $table->primary(['init_id','interv_id']);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_init_interventions');
    }
}
