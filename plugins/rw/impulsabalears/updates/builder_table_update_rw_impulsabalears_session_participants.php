<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsSessionParticipants extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_session_participants', function($table)
        {
            $table->integer('treatment_id')->nullable()->unsigned();
            $table->foreign('treatment_id')
                    ->references('id')
                    ->on('rw_impulsabalears_treatments')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_session_participants', function($table)
        {
            $table->dropForeign('rw_impulsabalears_session_participants_treatment_id_foreign');
            $table->dropColumn('treatment_id');
        });
    }
}