<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsInterventions2 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_interventions', function($table)
        {
            $table->integer('sort_order')->default(0);
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_interventions', function($table)
        {
            $table->dropColumn('sort_order');
        });
    }
}
