<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsStaticTexts extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_static_texts', function ($table)
        {
            $table->unique('key');
        });
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_static_texts', function ($table)
        {
            $table->dropUnique('rw_impulsabalears_static_texts_key_unique');
        });
    }
}