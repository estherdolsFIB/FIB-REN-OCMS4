<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsMeetings5 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_meetings', function($table)
        {
            $table->boolean('is_register')->default(1);
            $table->string('page_url')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_meetings', function($table)
        {
            $table->dropColumn('is_register');
            $table->dropColumn('page_url');
        });
    }
}
