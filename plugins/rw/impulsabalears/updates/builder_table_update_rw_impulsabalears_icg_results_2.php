<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsIcgResults2 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_icg_results', function($table)
        {
            $table->integer('current_position')->nullable()->unsigned(false)->default(null)->change();
            $table->integer('previous_position')->nullable()->unsigned(false)->default(null)->change();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_icg_results', function($table)
        {
            $table->decimal('current_position', 18, 10)->nullable()->unsigned(false)->default(null)->change();
            $table->decimal('previous_position', 18, 10)->nullable()->unsigned(false)->default(null)->change();
        });
    }
}
