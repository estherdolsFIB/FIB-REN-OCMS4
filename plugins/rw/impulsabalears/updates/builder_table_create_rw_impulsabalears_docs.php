<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsDocs extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_docs', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('title');
            $table->integer('category_id')->nullable()->unsigned();
            $table->foreign('category_id')
                    ->references('id')
                    ->on('rw_impulsabalears_doc_categories')
                    ->onUpdate('cascade')
                    ->onDelete('cascade');
            $table->integer('session_id')->nullable()->unsigned();
            $table->foreign('session_id')
                    ->references('id')
                    ->on('rw_impulsabalears_doc_sessions')
                    ->onUpdate('cascade')
                    ->onDelete('cascade');
            $table->integer('sort_order')->default(0);
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_docs', function ($table)
        {
            $table->dropForeign('rw_impulsabalears_docs_category_id_foreign');
            $table->dropForeign('rw_impulsabalears_docs_session_id_foreign');
        });
        Schema::dropIfExists('rw_impulsabalears_docs');
    }
}
