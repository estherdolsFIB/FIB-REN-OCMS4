<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsAplicationContents extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_aplication_contents', function($table)
        {
            $table->string('anchor')->nullable()->after('iframe');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_aplication_contents', function($table)
        {
            $table->dropColumn('anchor');
        });
    }
}