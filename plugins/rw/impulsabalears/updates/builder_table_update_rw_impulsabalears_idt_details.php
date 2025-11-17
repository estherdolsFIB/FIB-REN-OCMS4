<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsIdtDetails extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_idt_details', function($table)
        {
            $table->renameColumn('previous_socre', 'previous_score');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_idt_details', function($table)
        {
            $table->renameColumn('previous_score', 'previous_socre');
        });
    }
}
