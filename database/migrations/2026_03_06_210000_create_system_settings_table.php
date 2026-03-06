<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('text'); // text, textarea, image, boolean
            $table->string('group')->default('general'); // general, seo, contact
            $table->string('label')->nullable();
            $table->timestamps();
        });

        // Seed default settings
        $now = now();
        DB::table('system_settings')->insert([
            // General
            ['key' => 'system_name', 'value' => 'Eliyita', 'type' => 'text', 'group' => 'general', 'label' => 'System Name', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'system_full_name', 'value' => 'Eliyita Electronic Health Records', 'type' => 'text', 'group' => 'general', 'label' => 'Full System Name', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'tagline', 'value' => 'Electronic Health Record', 'type' => 'text', 'group' => 'general', 'label' => 'Tagline', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'logo', 'value' => null, 'type' => 'image', 'group' => 'general', 'label' => 'Logo', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'favicon', 'value' => null, 'type' => 'image', 'group' => 'general', 'label' => 'Favicon', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'footer_text', 'value' => 'Eliyita Health Management System. All rights reserved.', 'type' => 'text', 'group' => 'general', 'label' => 'Footer Text', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'admin_title', 'value' => 'Eliyita Management Portal', 'type' => 'text', 'group' => 'general', 'label' => 'Admin Portal Title', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'admin_subtitle', 'value' => 'Management Portal', 'type' => 'text', 'group' => 'general', 'label' => 'Admin Portal Subtitle', 'created_at' => $now, 'updated_at' => $now],

            // SEO
            ['key' => 'meta_description', 'value' => 'Eliyita EHR - Comprehensive Electronic Health Record system. Manage patients, appointments, medical records, and healthcare services.', 'type' => 'textarea', 'group' => 'seo', 'label' => 'Meta Description', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'meta_keywords', 'value' => 'EHR, Electronic Health Record, Healthcare, Medical Records, Patient Management, Digital Health', 'type' => 'textarea', 'group' => 'seo', 'label' => 'Meta Keywords', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'meta_author', 'value' => 'Eliyita', 'type' => 'text', 'group' => 'seo', 'label' => 'Meta Author', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'og_image', 'value' => null, 'type' => 'image', 'group' => 'seo', 'label' => 'Open Graph Image', 'created_at' => $now, 'updated_at' => $now],

            // Contact
            ['key' => 'contact_email', 'value' => null, 'type' => 'text', 'group' => 'contact', 'label' => 'Contact Email', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'contact_phone', 'value' => null, 'type' => 'text', 'group' => 'contact', 'label' => 'Contact Phone', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'contact_address', 'value' => null, 'type' => 'textarea', 'group' => 'contact', 'label' => 'Contact Address', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};
