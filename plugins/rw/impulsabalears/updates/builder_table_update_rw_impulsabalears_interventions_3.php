<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsInterventions3 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_interventions', function($table)
        {
            $table->string('link')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_interventions', function($table)
        {
            $table->dropColumn('link');
        });
    }
}
