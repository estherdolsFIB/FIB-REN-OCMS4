<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsAplications extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_aplications', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('title');
            $table->string('slug');
            $table->text('definition');
            $table->text('offering');
            $table->text('comment');
            $table->boolean('is_patrono')->default(0);
            $table->boolean('is_active')->default(1);
            $table->integer('sort_order')->default(0);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_aplications');
    }
}
