<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsAplicationResources extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_aplication_resources', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('aplication_id')->nullable()->unsigned();
            $table->foreign('aplication_id')
                ->references('id')
                ->on('rw_impulsabalears_aplications')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->string('title');
            $table->integer('sort_order')->default(0);
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_aplication_resources', function ($table)
            {
                $table->dropForeign('rw_impulsabalears_aplication_resources_aplication_id_foreign');
            });
        Schema::dropIfExists('rw_impulsabalears_aplication_resources');
    }
}
