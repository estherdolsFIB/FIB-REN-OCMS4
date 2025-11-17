<?php namespace Rw\Impulsabalears\Updates;

use Illuminate\Support\Facades\DB;
use Rw\Impulsabalears\Models\Intervention;
use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsInterQns extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_inter_qns', function($table)
        {
            $table->integer('pivot_sort_order')->default(0);
        });

        $interventions = Intervention::whereHas('questions')->get();
        $i = 1;
        foreach ($interventions as $intervention) {
            $questionIds = $intervention->questions->pluck('id')->toArray();

            foreach ($questionIds as $questionId) {
                $intervention->questions()->updateExistingPivot($questionId, ['pivot_sort_order' => $i]);
                $i++;
            }
        }
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_inter_qns', function($table)
        {
            $table->dropColumn('pivot_sort_order');
        });
    }
}