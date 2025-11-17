<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsMembers2 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_members', function($table)
        {
            $table->integer('treatment_id');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_members', function($table)
        {
            $table->dropColumn('treatment_id');
        });
    }
}
