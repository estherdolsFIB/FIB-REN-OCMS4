<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsMeetings extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_meetings', function($table)
        {
            $table->integer('initiative_id')->nullable()->unsigned();
            $table->integer('intervention_id')->nullable()->unsigned();
            $table->string('video_url')->nullable();
            $table->string('duration', 191)->nullable()->change();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_meetings', function($table)
        {
            $table->dropColumn('initiative_id');
            $table->dropColumn('intervention_id');
            $table->dropColumn('video_url');
            $table->string('duration', 191)->nullable(false)->change();
        });
    }
}