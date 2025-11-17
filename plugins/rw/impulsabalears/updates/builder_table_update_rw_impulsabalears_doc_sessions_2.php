<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsDocSessions2 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_doc_sessions', function($table)
        {
            $table->integer('tab_id')->nullable()->unsigned();
            $table->foreign('tab_id')
                ->references('id')
                ->on('rw_impulsabalears_doc_tabs')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_doc_sessions', function($table)
        {
            $table->dropForeign('rw_impulsabalears_doc_sessions_tab_id_foreign');
            $table->dropColumn('tab_id');
        });
    }
}
