<?php namespace fib\Ren\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateFibRenVoicesQuestions extends Migration
{
    public function up()
    {
        Schema::table('fib_ren_voices_questions', function($table)
        {
            $table->renameColumn('id_download', 'is_download');
        });
    }
    
    public function down()
    {
        Schema::table('fib_ren_voices_questions', function($table)
        {
            $table->renameColumn('is_download', 'id_download');
        });
    }
}
