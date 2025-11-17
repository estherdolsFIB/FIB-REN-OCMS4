<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsMeetings extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_meetings', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('organizer_id')->nullable()->unsigned();
            $table->foreign('organizer_id')
                ->references('id')
                ->on('rw_impulsabalears_impulse_company')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->string('location');
            $table->string('duration');
            $table->string('name');
            $table->date('date');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_meetings', function ($table)
        {
            $table->dropForeign('rw_impulsabalears_meetings_organizer_id_foreign');
        });
        Schema::dropIfExists('rw_impulsabalears_meetings');
    }
}