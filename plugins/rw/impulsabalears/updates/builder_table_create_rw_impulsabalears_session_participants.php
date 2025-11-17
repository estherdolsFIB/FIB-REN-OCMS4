<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsSessionParticipants extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_session_participants', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('name');
            $table->string('surname');
            $table->string('company');
            $table->integer('serie_id')->nullable()->unsigned();
            $table->foreign('serie_id')
                    ->references('id')
                    ->on('rw_impulsabalears_series')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
        });
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_session_participants', function ($table)
        {
            $table->dropForeign('rw_impulsabalears_session_participants_serie_id_foreign');
        });
        Schema::dropIfExists('rw_impulsabalears_session_participants');
    }
}