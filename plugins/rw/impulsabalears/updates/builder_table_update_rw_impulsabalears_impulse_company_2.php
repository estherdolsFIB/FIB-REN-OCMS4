<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsImpulseCompany2 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_impulse_company', function($table)
        {
            $table->integer('meeting_id')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_impulse_company', function($table)
        {
            $table->dropColumn('meeting_id');
        });
    }
}
