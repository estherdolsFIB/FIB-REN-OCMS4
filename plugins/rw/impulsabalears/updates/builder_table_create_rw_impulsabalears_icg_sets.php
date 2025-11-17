<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsIcgSets extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_icg_sets', function($table)
        {
            $table->engine = 'InnoDB';
            $table->string('set_code');
            $table->string('set_name');
            $table->primary(['set_code']);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_icg_sets');
    }
}