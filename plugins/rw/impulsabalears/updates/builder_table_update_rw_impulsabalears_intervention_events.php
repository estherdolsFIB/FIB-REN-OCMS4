<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsInterventionEvents extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_intervention_events', function($table)
        {
            $table->dateTime('date_end')->nullable();
            $table->text('organizers')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_intervention_events', function($table)
        {
            $table->dropColumn('date_end');
            $table->dropColumn('organizers');
        });
    }
}
