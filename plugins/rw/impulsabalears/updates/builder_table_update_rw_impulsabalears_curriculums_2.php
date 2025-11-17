<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsCurriculums2 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_curriculums', function($table)
        {
            $table->text('introduction')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('email')->nullable();
            $table->dropColumn('name');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_curriculums', function($table)
        {
            $table->dropColumn('introduction');
            $table->dropColumn('linkedin');
            $table->dropColumn('email');
            $table->string('name', 191)->nullable();
        });
    }
}
