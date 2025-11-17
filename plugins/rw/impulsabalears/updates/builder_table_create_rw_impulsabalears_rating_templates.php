<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsRatingTemplates extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_rating_templates', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('form_id');
            $table->string('name');
            $table->date('date');
            $table->integer('user_id');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_rating_templates');
    }
}
