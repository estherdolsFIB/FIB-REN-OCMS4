<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsAplicationContents3 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_aplication_contents', function($table)
        {
            $table->string('component', 191)->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_aplication_contents', function($table)
        {
            $table->dropColumn('component');
        });
    }
}