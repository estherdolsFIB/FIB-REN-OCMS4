<?php namespace Rw\Impulsabalears\Updates;

use Rw\Impulsabalears\Models\StrategicInitiative;
use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsInitQns extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_init_qns', function($table)
        {
            $table->integer('pivot_sort_order')->default(0);
        });

        $initiatives = StrategicInitiative::whereHas('questions')->get();
        $i = 1;
        foreach ($initiatives as $initiative) {
            $questionIds = $initiative->questions->pluck('id')->toArray();

            foreach ($questionIds as $questionId) {
                $initiative->questions()->updateExistingPivot($questionId, ['pivot_sort_order' => $i]);
                $i++;
            }
        }
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_init_qns', function($table)
        {
            $table->dropColumn('pivot_sort_order');
        });
    }
}