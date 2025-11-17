<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsProfiles extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_profiles', function($table)
        {
            $table->integer('joomla_id')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_profiles', function($table)
        {
            $table->dropColumn('joomla_id');
        });
    }
}
