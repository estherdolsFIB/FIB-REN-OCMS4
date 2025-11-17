<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsCompanyTypes extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_company_types', function($table)
        {
            $table->engine = 'InnoDB';
            $table->integer('company_id')->unsigned();
            $table->foreign('company_id')
                ->references('id')
                ->on('rw_impulsabalears_impulse_company')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->integer('type_id')->unsigned();
            $table->foreign('type_id')
                ->references('id')
                ->on('rw_impulsabalears_types')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->primary(['company_id','type_id']);
        });
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_company_types', function ($table)
        {
            $table->dropForeign('rw_impulsabalears_company_types_company_id_foreign');
            $table->dropForeign('rw_impulsabalears_company_types_type_id_foreign');
        });
        Schema::dropIfExists('rw_impulsabalears_company_types');
    }
}
