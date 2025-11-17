<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsCurriculums extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_curriculums', function($table)
        {
            $table->integer('member_id');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_curriculums', function($table)
        {
            $table->dropColumn('member_id');
        });
    }
}
