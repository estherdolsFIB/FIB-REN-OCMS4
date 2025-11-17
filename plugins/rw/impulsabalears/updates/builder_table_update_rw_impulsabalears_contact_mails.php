<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsContactMails extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_contact_mails', function($table)
        {
            $table->string('type')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_contact_mails', function($table)
        {
            $table->dropColumn('type');
        });
    }
}
