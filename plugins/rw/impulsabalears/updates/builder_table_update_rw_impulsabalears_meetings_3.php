<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsMeetings3 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_meetings', function($table)
        {
            $table->dateTime('date_end')->nullable();
            $table->text('organizers')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_meetings', function($table)
        {
            $table->dropColumn('date_end');
            $table->dropColumn('organizers');
        });
    }
}
