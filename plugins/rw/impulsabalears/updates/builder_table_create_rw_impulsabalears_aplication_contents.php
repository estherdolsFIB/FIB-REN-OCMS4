<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsAplicationContents extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_aplication_contents', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('iframe');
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
        Schema::table('rw_impulsabalears_aplication_contents', function ($table)
        {
            $table->dropForeign('rw_impulsabalears_aplication_contents_aplication_id_foreign');
        });
        Schema::dropIfExists('rw_impulsabalears_aplication_contents');
    }
}
