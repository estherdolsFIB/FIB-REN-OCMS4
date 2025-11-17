<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsInitiatives3 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_initiatives', function($table)
        {
            $table->dropColumn('description');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_initiatives', function($table)
        {
            $table->text('description')->nullable();
        });
    }
}