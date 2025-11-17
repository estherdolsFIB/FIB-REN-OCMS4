<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsIcgResults extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_icg_results', function($table)
        {
            $table->string('pillar_code')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_icg_results', function($table)
        {
            $table->dropColumn('pillar_code');
        });
    }
}
