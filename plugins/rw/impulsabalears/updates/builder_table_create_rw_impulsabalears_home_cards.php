<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsHomeCards extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_home_cards', function ($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->text('title');
            $table->string('link');
            $table->integer('pdf_id');
            $table->string('page');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(0);
        });
    }

    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_home_cards');
    }
}