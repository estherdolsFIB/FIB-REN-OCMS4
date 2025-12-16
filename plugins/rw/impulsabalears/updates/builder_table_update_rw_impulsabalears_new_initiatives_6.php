<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsNewInitiatives6 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_new_initiatives', function($table)
        {
            $table->dropColumn('order');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_new_initiatives', function($table)
        {
            $table->integer('order')->nullable();
        });
    }
}
