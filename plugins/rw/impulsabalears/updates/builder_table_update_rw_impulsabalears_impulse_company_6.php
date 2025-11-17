<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsImpulseCompany6 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_impulse_company', function ($table)
        {
            $table->dropColumn('iniciative_id');
            $table->dropColumn('period_from');
            $table->dropColumn('notice_id');
            $table->dropColumn('period_to');
            $table->dropColumn('itinerary_id');
            $table->dropColumn('meeting_id');
            $table->string('slug')->nullable();
        });
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_impulse_company', function ($table)
        {
            $table->integer('iniciative_id')->nullable();
            $table->date('period_from');
            $table->integer('notice_id')->nullable();
            $table->date('period_to')->nullable();
            $table->integer('itinerary_id')->nullable();
            $table->integer('meeting_id')->nullable();
            $table->dropColumn('slug');
        });
    }
}