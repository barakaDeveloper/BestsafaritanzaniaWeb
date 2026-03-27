<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->foreignId('package_id')->nullable()->after('package')->constrained('packages')->nullOnDelete();
            $table->foreignId('hiking_tour_id')->nullable()->after('package_id')->constrained('hiking_tours')->nullOnDelete();
            $table->string('inquiry_type')->default('general')->after('hiking_tour_id');
            $table->string('country')->nullable()->after('phone');
            $table->text('special_requirements')->nullable()->after('message');
            $table->string('preferred_contact_method')->nullable()->after('country');
            $table->string('emergency_contact_name')->nullable()->after('preferred_contact_method');
            $table->string('emergency_contact_phone')->nullable()->after('emergency_contact_name');
            $table->decimal('budget_min', 10, 2)->nullable()->after('duration');
            $table->decimal('budget_max', 10, 2)->nullable()->after('budget_min');
            $table->enum('travel_style', ['luxury', 'mid-range', 'budget', 'backpacker'])->nullable()->after('budget_max');
            $table->json('selected_activities')->nullable()->after('travel_style');
            $table->json('accommodation_preferences')->nullable()->after('selected_activities');
            $table->boolean('is_visa_required')->nullable()->after('accommodation_preferences');
            $table->boolean('has_airline_tickets')->nullable()->after('is_visa_required');
            $table->string('airline_arrival_flight')->nullable()->after('has_airline_tickets');
            $table->string('airline_departure_flight')->nullable()->after('airline_arrival_flight');
            $table->integer('adults_count')->nullable()->after('travelers');
            $table->integer('children_count')->nullable()->after('adults_count');
            $table->string('referral_source')->nullable()->after('notes');
            $table->timestamp('first_contact_at')->nullable()->after('follow_up_date');
            $table->timestamp('converted_at')->nullable()->after('first_contact_at');
        });
    }

    public function down(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->dropColumn([
                'package_id',
                'hiking_tour_id',
                'inquiry_type',
                'country',
                'special_requirements',
                'preferred_contact_method',
                'emergency_contact_name',
                'emergency_contact_phone',
                'budget_min',
                'budget_max',
                'travel_style',
                'selected_activities',
                'accommodation_preferences',
                'is_visa_required',
                'has_airline_tickets',
                'airline_arrival_flight',
                'airline_departure_flight',
                'adults_count',
                'children_count',
                'referral_source',
                'first_contact_at',
                'converted_at',
            ]);
        });
    }
};