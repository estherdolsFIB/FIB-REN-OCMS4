<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsInterventionEvents extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_intervention_events', function ($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('name');
            $table->integer('organizer_id')->nullable()->unsigned();
            $table->foreign('organizer_id')
                ->references('id')
                ->on('rw_impulsabalears_impulse_company')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->string('context_of')->nullable();
            $table->dateTime('date');
            $table->string('location');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_intervention_events', function ($table)
        {
            $table->dropForeign('rw_impulsabalears_intervention_events_organizer_id_foreign');
        });
        Schema::dropIfExists('rw_impulsabalears_intervention_events');
    }
}