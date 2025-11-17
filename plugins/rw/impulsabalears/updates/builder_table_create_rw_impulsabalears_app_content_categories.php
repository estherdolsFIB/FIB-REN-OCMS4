<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsAppContentCategories extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_app_content_categories', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('title');
            $table->integer('aplication_id')->nullable()->unsigned();
            $table->foreign('aplication_id')
                    ->references('id')
                    ->on('rw_impulsabalears_aplications')
                    ->onUpdate('cascade')
                    ->onDelete('cascade');
            $table->integer('sort_order')->default(0);
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_app_content_categories', function ($table)
        {
            $table->dropForeign('rw_impulsabalears_app_content_categories_aplication_id_foreign');
        });
        Schema::dropIfExists('rw_impulsabalears_app_content_categories');
    }
}
