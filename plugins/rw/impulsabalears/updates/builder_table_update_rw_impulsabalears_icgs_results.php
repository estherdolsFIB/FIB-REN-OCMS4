<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsIcgsResults extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_icgs_results', function($table)
        {
            $table->text('definition')->nullable()->change();
            $table->integer('current_position')->nullable()->change();
            $table->integer('previous_position')->nullable()->change();
            $table->decimal('current_score', 18, 10)->nullable()->change();
            $table->decimal('previous_score', 18, 10)->nullable()->change();
            $table->decimal('current_performance', 18, 10)->nullable()->change();
            $table->decimal('previous_performance', 18, 10)->nullable()->change();
            $table->decimal('current_distance', 18, 10)->nullable()->change();
            $table->decimal('previous_distance', 18, 10)->nullable()->change();
            $table->string('leading_code', 191)->nullable()->change();
            $table->string('leading_region', 191)->nullable()->change();
            $table->decimal('valor_ind', 18, 10)->nullable()->change();
            $table->string('pillar_code', 191)->nullable()->change();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_icgs_results', function($table)
        {
            $table->text('definition')->nullable(false)->change();
            $table->integer('current_position')->nullable(false)->change();
            $table->integer('previous_position')->nullable(false)->change();
            $table->decimal('current_score', 18, 10)->nullable(false)->change();
            $table->decimal('previous_score', 18, 10)->nullable(false)->change();
            $table->decimal('current_performance', 18, 10)->nullable(false)->change();
            $table->decimal('previous_performance', 18, 10)->nullable(false)->change();
            $table->decimal('current_distance', 18, 10)->nullable(false)->change();
            $table->decimal('previous_distance', 18, 10)->nullable(false)->change();
            $table->string('leading_code', 191)->nullable(false)->change();
            $table->string('leading_region', 191)->nullable(false)->change();
            $table->decimal('valor_ind', 18, 10)->nullable(false)->change();
            $table->string('pillar_code', 191)->nullable(false)->change();
        });
    }
}
