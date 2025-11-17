<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsInterventions extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_interventions', function($table)
        {
            $table->text('description')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_interventions', function($table)
        {
            $table->dropColumn('description');
        });
    }
}
