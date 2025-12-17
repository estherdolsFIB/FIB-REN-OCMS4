<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsNewInitiatives3 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_new_initiatives', function($table)
        {
            $table->string('color', 10)->nullable(false)->unsigned(false)->default(null)->comment(null)->change();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_new_initiatives', function($table)
        {
            $table->integer('color')->nullable(false)->unsigned(false)->default(null)->comment(null)->change();
        });
    }
}
