<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsMembers5 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_members', function($table)
        {
            $table->string('email')->nullable();
        });
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_members', function($table)
        {
            $table->dropColumn('email');
        });
    }
}