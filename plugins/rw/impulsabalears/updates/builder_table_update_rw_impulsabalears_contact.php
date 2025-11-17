<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsContact extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_contact_mails', function ($table)
        {
            $table->integer('subject_id')->nullable()->unsigned()->change();
            $table->foreign('subject_id')
                ->references('id')
                ->on('rw_impulsabalears_mail_subjects')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_contact_mails', function ($table)
        {
            $table->dropForeign('subject_id');
            $table->integer('subject_id')->nullable(false)->unsigned(false)->change();
        });
    }
}