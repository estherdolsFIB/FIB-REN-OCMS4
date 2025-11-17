<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsImpulseCompany5 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_impulse_company', function($table)
        {
            $table->dropColumn('date');
            $table->dropColumn('featured_serimpulso');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_impulse_company', function($table)
        {
            $table->date('date');
            $table->boolean('featured_serImpulso')->default(0);
        });
    }
}
