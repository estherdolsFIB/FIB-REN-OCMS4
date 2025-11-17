<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsImpulseCompany7 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_impulse_company', function ($table)
        {
            $table->string('manager_position')->nullable();
        });
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_impulse_company', function ($table)
        {
            $table->dropColumn('manager_position');
        });
    }
}