<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsCategories extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_categories', function ($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('name');
            $table->string('slug');
            $table->text('description');
            $table->integer('sort_order')->default(0);
            $table->index(['slug']);
        });
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_categories', function ($table)
        {
            $table->dropIndex('rw_impulsabalears_categories_slug_index');
        });
        Schema::dropIfExists('rw_impulsabalears_categories');
    }
}