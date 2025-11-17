<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsStrategicInitiatives3 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_strategic_initiatives', function($table)
        {
            $table->boolean('is_orange')->default(0);
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_strategic_initiatives', function($table)
        {
            $table->dropColumn('is_orange');
        });
    }
}
