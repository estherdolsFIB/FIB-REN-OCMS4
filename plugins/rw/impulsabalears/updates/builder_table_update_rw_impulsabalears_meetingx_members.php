<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsMeetingxMembers extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_meetingx_members', function($table)
        {
            $table->integer('meeting')->default(1);
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_meetingx_members', function($table)
        {
            $table->dropColumn('meeting');
        });
    }
}
