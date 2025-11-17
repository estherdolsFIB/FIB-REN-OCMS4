<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsCurriculums extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_curriculums', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('name')->nullable();
            $table->text('content');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_curriculums');
    }
}
