<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsSessions extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_sessions', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('serie_id')->nullable()->unsigned();
            $table->foreign('serie_id')
                ->references('id')
                ->on('rw_impulsabalears_series')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->integer('initiative_id')->nullable()->unsigned();
            $table->foreign('initiative_id')
                ->references('id')
                ->on('rw_impulsabalears_initiatives')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->integer('intervention_id')->nullable()->unsigned();
            $table->foreign('intervention_id')
                ->references('id')
                ->on('rw_impulsabalears_interventions')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->string('number');
            $table->date('date');
            $table->text('goal');
            $table->text('main_aspects');
            $table->string('duration');
        });
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_sessions', function ($table)
        {
            $table->dropForeign('rw_impulsabalears_sessions_serie_id_foreign');
            $table->dropForeign('rw_impulsabalears_sessions_initiative_id_foreign');
            $table->dropForeign('rw_impulsabalears_sessions_intervention_id_foreign');
        });
        Schema::dropIfExists('rw_impulsabalears_sessions');
    }
}
