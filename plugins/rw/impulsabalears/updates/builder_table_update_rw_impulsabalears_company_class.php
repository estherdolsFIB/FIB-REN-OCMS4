<?php namespace Rw\Impulsabalears\Updates;

use Rw\Impulsabalears\Models\CompanyClassification;
use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsCompanyClass extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_company_class', function($table)
        {
            $table->integer('sort_order')->default(0);
        });

        $companyClass = CompanyClassification::all();
        $i = 1;
        foreach ($companyClass as $element) {
            $element->sort_order = $i;
            $element->save();
            $i++;
        }
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_company_class', function($table)
        {
            $table->dropColumn('sort_order');
        });
    }
}