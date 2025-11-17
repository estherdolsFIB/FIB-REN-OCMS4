<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsRencaseMails extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_rencase_mails', function($table)
        {
            $table->timestamp('deleted_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_rencase_mails', function($table)
        {
            $table->dropColumn('deleted_at');
        });
    }
}