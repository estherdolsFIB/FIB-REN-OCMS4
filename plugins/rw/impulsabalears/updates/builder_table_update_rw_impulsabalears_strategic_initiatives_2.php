<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsStrategicInitiatives2 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_strategic_initiatives', function($table)
        {
            $table->text('short_description')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_strategic_initiatives', function($table)
        {
            $table->dropColumn('short_description');
        });
    }
}
