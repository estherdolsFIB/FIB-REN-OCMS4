<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsRenVoicesQuestions extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_ren_voices_questions', function($table)
        {
            $table->boolean('is_download');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_ren_voices_questions', function($table)
        {
            $table->dropColumn('is_download');
        });
    }
}
