<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsRenVoices extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_ren_voices', function($table)
        {
            $table->string('position')->nullable();
            $table->string('read_time')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_ren_voices', function($table)
        {
            $table->dropColumn('position');
            $table->dropColumn('read_time');
        });
    }
}
