<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsIcgRankings extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_icg_rankings', function($table)
        {
            $table->string('country_code', 10)->nullable(false)->unsigned(false)->default(null)->change();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_icg_rankings', function($table)
        {
            $table->integer('country_code')->nullable(false)->unsigned(false)->default(null)->change();
        });
    }
}