<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsMembers4 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_members', function($table)
        {
            $table->integer('company_id')->nullable()->unsigned();
            $table->foreign('company_id')
                    ->references('id')
                    ->on('rw_impulsabalears_impulse_company')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
        });
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_members', function($table)
        {
            $table->dropForeign('rw_impulsabalears_members_company_id_foreign');
            $table->dropColumn('company_id');
        });
    }
}