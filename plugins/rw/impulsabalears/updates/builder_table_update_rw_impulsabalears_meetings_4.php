<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsMeetings4 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_meetings', function($table)
        {
            $table->boolean('is_list')->default(1);
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_meetings', function($table)
        {
            $table->dropColumn('is_list');
        });
    }
}
