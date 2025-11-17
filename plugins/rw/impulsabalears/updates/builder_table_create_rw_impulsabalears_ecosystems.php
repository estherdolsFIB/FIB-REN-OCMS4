<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsEcosystems extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_ecosystems', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('description', 80);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_ecosystems');
    }
}
