<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsImpulseCompany3 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_impulse_company', function($table)
        {
            $table->renameColumn('notce_id', 'notice_id');
            $table->renameColumn('peritod_to', 'period_to');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_impulse_company', function($table)
        {
            $table->renameColumn('notice_id', 'notce_id');
            $table->renameColumn('period_to', 'peritod_to');
        });
    }
}
