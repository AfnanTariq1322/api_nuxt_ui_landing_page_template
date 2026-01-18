<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PricingPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void{
        \App\Models\PricingPlan::create([
            'title' => 'Pro Developer',
            'description' => 'Perfect for individual developers focused on maximizing productivity.',
            'price' => '$199',
            'features' => [
                'AI productivity tracking',
                'Smart distraction alerts',
                'Personal code snippet library',
                'Deep Work Mode',
                'Performance analytics dashboard',
                'Priority email support'
            ],
            'button_label' => 'Buy now',
            'button_link' => '#',
            'button_variant' => 'outline',
            'highlight' => false
        ]);

        \App\Models\PricingPlan::create([
            'title' => 'Team Developer',
            'description' => 'For bootstrappers and indie hackers.',
            'price' => '$299',
            'features' => [
                'Everything in Pro Developer',
                'Team productivity analytics',
                'Collaborative code sharing',
                'Cross-team performance tracking',
                'Priority team support'
            ],
            'button_label' => 'Buy now',
            'button_link' => '#',
            'button_variant' => 'subtle',
            'highlight' => true
        ]);
    }
}
 