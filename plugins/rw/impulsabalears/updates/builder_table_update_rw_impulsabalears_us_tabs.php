<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsUsTabs extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_us_tabs', function($table)
        {
            $table->string('video')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_us_tabs', function($table)
        {
            $table->dropColumn('video');
        });
    }
}