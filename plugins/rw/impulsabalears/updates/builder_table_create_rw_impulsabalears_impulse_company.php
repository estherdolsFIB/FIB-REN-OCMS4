<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsImpulseCompany extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_impulse_company', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('name');
            $table->integer('iniciative_id')->nullable();
            $table->date('period_from');
            $table->integer('notce_id')->nullable();
            $table->date('peritod_to')->nullable();
            $table->integer('itinerary_id')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_impulse_company');
    }
}
