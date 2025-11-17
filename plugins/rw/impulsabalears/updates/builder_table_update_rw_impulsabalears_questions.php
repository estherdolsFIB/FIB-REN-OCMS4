<?php namespace Rw\Impulsabalears\Updates;

use Rw\Impulsabalears\Models\Question;
use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsQuestions extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_questions', function($table)
        {
            $table->integer('sort_order')->default(0);
        });

        $questions = Question::all();
        $i = 1;
        foreach ($questions as $element) {
            $element->sort_order = $i;
            $element->save();
            $i++;
        }
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_questions', function($table)
        {
            $table->dropColumn('sort_order');
        });
    }
}