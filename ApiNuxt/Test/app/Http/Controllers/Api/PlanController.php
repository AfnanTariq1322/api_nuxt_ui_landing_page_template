<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PricingPlan;
class PlanController extends Controller
{
    public function index()
    {
        return response()->json([
            'title' => 'Choose your plan',
            'description' => 'Simple and transparent pricing. No hidden fees, no surprises.',
            'plans' => PricingPlan::all()->map(function ($plan) {
                return [
                    'title' => $plan->title,
                    'description' => $plan->description,
                    'price' => $plan->price,
                    'features' => $plan->features,
                    'button_label' => $plan->button_label,
                    'button_link' => $plan->button_link,
                    'button_variant' => $plan->button_variant,
                    'highlight' => $plan->highlight,
                ];
            })
        ]);
    }
}
