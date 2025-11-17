<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsImpulseCompany9 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_impulse_company', function($table)
        {
            $table->boolean('is_patrono')->default(0);
        });
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_impulse_company', function($table)
        {
            $table->dropColumn('is_patrono');
        });
    }
}