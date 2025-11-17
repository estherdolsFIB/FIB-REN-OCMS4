<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsStrategicInitiatives extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_strategic_initiatives', function ($table)
        {
            $table->text('slug')->nullable();
            $table->text('description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->dropColumn('start_date');
            $table->dropColumn('finish_date');
        });
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_strategic_initiatives', function ($table)
        {
            $table->dropColumn('description');
            $table->dropColumn('sort_order');
            $table->dropColumn('slug');
            $table->date('start_date')->nullable();
            $table->date('finish_date')->nullable();
        });
    }
}