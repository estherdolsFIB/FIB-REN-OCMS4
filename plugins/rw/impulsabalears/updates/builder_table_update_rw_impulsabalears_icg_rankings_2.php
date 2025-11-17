<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsIcgRankings2 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_icg_rankings', function($table)
        {
            $table->dropColumn('region');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_icg_rankings', function($table)
        {
            $table->string('region', 191);
        });
    }
}
