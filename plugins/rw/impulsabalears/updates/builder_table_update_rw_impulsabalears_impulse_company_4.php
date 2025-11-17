<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsImpulseCompany4 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_impulse_company', function($table)
        {
            $table->text('description')->nullable();
            $table->text('manager_quote')->nullable();
            $table->string('manager_name')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_impulse_company', function($table)
        {
            $table->dropColumn('description');
            $table->dropColumn('manager_quote');
            $table->dropColumn('manager_name');
        });
    }
}
