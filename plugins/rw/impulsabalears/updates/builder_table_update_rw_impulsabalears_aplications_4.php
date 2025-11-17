<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsAplications4 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_aplications', function($table)
        {
            $table->string('component')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_aplications', function($table)
        {
            $table->dropColumn('component');
        });
    }
}
