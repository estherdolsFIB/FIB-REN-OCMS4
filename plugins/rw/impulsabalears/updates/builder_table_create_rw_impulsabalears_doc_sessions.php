<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsDocSessions extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_doc_sessions', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('title');
            $table->string('date');
            $table->integer('year');
            $table->integer('category_id')->nullable()->unsigned();
            $table->foreign('category_id')
                ->references('id')
                ->on('rw_impulsabalears_doc_categories')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->integer('sort_order')->default(0);
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_doc_sessions', function ($table)
        {
            $table->dropForeign('rw_impulsabalears_doc_sessions_category_id_foreign');
        });
        Schema::dropIfExists('rw_impulsabalears_doc_sessions');
    }
}
