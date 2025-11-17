<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsFuncMembers extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_func_members', function($table)
        {
            $table->engine = 'InnoDB';
            $table->integer('member_id')->unsigned();
            $table->foreign('member_id')
                ->references('id')
                ->on('rw_impulsabalears_members')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->integer('function_id')->unsigned();
            $table->foreign('function_id')
                ->references('id')
                ->on('rw_impulsabalears_governances')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->primary(['member_id','function_id']);
        });
    }
    
    public function down()
    {
         Schema::table('rw_impulsabalears_func_members', function ($table)
        {
            $table->dropForeign('rw_impulsabalears_func_members_member_id_foreign');
            $table->dropForeign('rw_impulsabalears_func_members_function_id_foreign');
        }); 
        Schema::dropIfExists('rw_impulsabalears_func_members');
    }
}