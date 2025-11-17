<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsStrategicInitiatives extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_strategic_initiatives', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('name');
            $table->date('start_date')->nullable();
            $table->date('finish_date')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_strategic_initiatives');
    }
}