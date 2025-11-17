<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsIdtResultsUnits extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_idt_results_units', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('desc');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_idt_results_units');
    }
}
