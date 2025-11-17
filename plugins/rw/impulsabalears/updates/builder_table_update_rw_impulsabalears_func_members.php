<?php namespace Rw\Impulsabalears\Updates;

use Rw\Impulsabalears\Models\UsFunction;
use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsFuncMembers extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_func_members', function($table)
        {
            $table->integer('pivot_sort_order')->default(0);
        });

        $functions = UsFunction::all();
        $i = 0;
        foreach ($functions as $function) {
            foreach ($function->members as $member) {
                $member->pivot->pivot_sort_order = $i;
                $member->pivot->save();
                $member->save();
                $i++;
            }
        }
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_func_members', function($table)
        {
            $table->dropColumn('pivot_sort_order');
        });
    }
}