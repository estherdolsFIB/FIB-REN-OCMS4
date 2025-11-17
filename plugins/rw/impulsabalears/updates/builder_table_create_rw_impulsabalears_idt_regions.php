<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsIdtRegions extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_idt_regions', function($table)
        {
            $table->engine = 'InnoDB';
            $table->string('nuts');
            $table->string('region');
            $table->string('country_code');
            $table->primary(['nuts']);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_idt_regions');
    }
}
