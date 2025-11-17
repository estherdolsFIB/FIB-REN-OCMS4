<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsProfiles2 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_profiles', function($table)
        {
            $table->string('language')->default('es');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_profiles', function($table)
        {
            $table->dropColumn('language');
        });
    }
}
