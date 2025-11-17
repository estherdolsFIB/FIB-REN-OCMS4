<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsIdtSpainResults extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_idt_spain_results', function($table)
        {
            $table->renameColumn('results_unit_id', 'results_units_id');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_idt_spain_results', function($table)
        {
            $table->renameColumn('results_units_id', 'results_unit_id');
        });
    }
}
