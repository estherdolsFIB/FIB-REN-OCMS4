<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsSessionParticipants2 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_session_participants', function($table)
        {
            $table->integer('type_id')->nullable()->unsigned();
            $table->foreign('type_id')
                    ->references('id')
                    ->on('rw_impulsabalears_participants_types')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_session_participants', function($table)
        {
            $table->dropForeign('rrw_impulsabalears_session_participants_type_id_foreign');
            $table->dropColumn('type_id');
        });
    }
}
