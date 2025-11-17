<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsDocSessions extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_doc_sessions', function($table)
        {
            $table->dropForeign('rw_impulsabalears_doc_sessions_category_id_foreign');
            $table->dropColumn('category_id');
            $table->dropColumn('year');
        });
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_doc_sessions', function($table)
        {
            $table->integer('category_id')->nullable()->unsigned();
            $table->foreign('category_id')
                ->references('id')
                ->on('rw_impulsabalears_doc_categories')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->integer('year');
        });
    }
}