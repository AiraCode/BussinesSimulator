<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Competitor;
use App\Models\Event;
use App\Models\Economy;
use App\Models\Finance;
use App\Models\News;
use App\Models\Research;
use App\Models\Stock;
use Illuminate\Support\Facades\Auth;

class GameController extends Controller
{
    public function nextTurn()
    {
        $user = Auth::user();
        $company = $user->company;

        if (!$company) {
            return back()->with('error', 'Company not found.');
        }

        $messages = [];

        // ============================================================
        // 1. ADVANCE TIME
        // ============================================================
        $company->current_month++;
        if ($company->current_month > 12) {
            $company->current_month = 1;
            $company->current_year++;
        }

        // ============================================================
        // 2. PRODUCTION & SALES (Factory → Product → Revenue)
        // ============================================================
        $totalRevenue = 0;
        $totalProductionCost = 0;

        $factories = $company->factories;
        $avgEfficiency = $factories->count() > 0
            ? $factories->avg('efficiency') / 100
            : 0.5; // No factory = outsourcing at 50% efficiency

        foreach ($company->products as $product) {
            // Units produced = base demand * factory efficiency * product demand%
            $unitsSold = (int)($product->demand * $avgEfficiency * ($product->popularity / 100 + 0.5));
            $unitsSold = max(5, $unitsSold); // Minimum 5 sales

            // Revenue from sales
            $revenue = $unitsSold * $product->price;
            $totalRevenue += $revenue;

            // Production cost
            $cost = $unitsSold * $product->production_cost;
            $totalProductionCost += $cost;

            // Product lifecycle progression
            $this->advanceLifecycle($product);
            $product->save();
        }

        // ============================================================
        // 3. HR - SALARY & MORALE
        // ============================================================
        $totalSalary = 0;
        foreach ($company->employees as $employee) {
            $totalSalary += $employee->salary;

            // Morale fluctuation based on salary satisfaction and burnout
            $salaryBonus = $employee->salary >= 6000 ? 2 : -1;
            $employee->morale += rand(-3, 3) + $salaryBonus;
            $employee->morale = max(0, min(100, $employee->morale));

            // Burnout mechanic
            if ($employee->morale > 75) {
                $employee->burnout = max(0, $employee->burnout - 2);
            } else {
                $employee->burnout = min(100, $employee->burnout + 2);
            }

            // Productivity is driven by morale and burnout
            $employee->productivity = max(10, min(100,
                (int)(($employee->morale * 0.6) + ((100 - $employee->burnout) * 0.4))
            ));
            $employee->save();
        }

        $company->employee_count = $company->employees()->count();

        // ============================================================
        // 4. FACTORY MAINTENANCE COSTS
        // ============================================================
        $totalMaintenance = 0;
        foreach ($factories as $factory) {
            $totalMaintenance += $factory->maintenance_cost;
            // Slight efficiency decay (factories age)
            $factory->efficiency = max(40, $factory->efficiency - rand(0, 1));
            $factory->save();
        }

        // ============================================================
        // 5. LOGISTICS COSTS
        // ============================================================
        $totalLogisticsCost = 0;
        foreach ($company->logistics as $logistic) {
            $totalLogisticsCost += $logistic->shipping_cost * 100; // per 100 units shipped
        }

        // ============================================================
        // 6. RESEARCH PROGRESS
        // ============================================================
        $totalResearchCost = 0;
        $activeResearches = Research::where('company_id', $company->id)
            ->where('completed', false)->get();
        foreach ($activeResearches as $research) {
            $progressGain = (int)(100 / max(1, $research->technology->research_time));
            $research->progress = min(100, $research->progress + $progressGain);
            $totalResearchCost += $research->assigned_budget;

            if ($research->progress >= 100) {
                $research->completed = true;
                $company->innovation_score += $research->technology->efficiency_bonus;
                $messages[] = '🔬 Research Complete: ' . $research->technology->technology_name;
            }
            $research->save();
        }

        // ============================================================
        // 7. FINANCIAL CALCULATION
        // ============================================================
        $totalExpense = $totalSalary + $totalProductionCost + $totalMaintenance + $totalLogisticsCost + $totalResearchCost;
        $tax = $totalRevenue * 0.1; // 10% tax rate
        $profit = $totalRevenue - $totalExpense - $tax;

        $company->cash += $profit;

        // Create finance record for this turn
        Finance::create([
            'company_id' => $company->id,
            'revenue' => $totalRevenue,
            'expense' => $totalExpense,
            'profit' => $profit,
            'tax' => $tax,
            'cashflow' => $profit,
            'operating_cost' => $totalMaintenance + $totalLogisticsCost,
            'networth' => $company->cash + $company->company_value,
        ]);

        // ============================================================
        // 8. STOCK PRICE UPDATE
        // ============================================================
        $stock = Stock::where('company_id', $company->id)->first();
        if ($stock) {
            $profitImpact = $profit > 0 ? rand(1, 5) / 10 : rand(-8, -1) / 10;
            $sentimentBonus = $company->reputation > 70 ? 0.3 : ($company->reputation < 30 ? -0.5 : 0);
            $stock->stock_price = max(0.50, $stock->stock_price + $profitImpact + $sentimentBonus);
            $stock->market_sentiment = $profit > 5000 ? 'bullish' : ($profit < -2000 ? 'bearish' : 'neutral');
            $stock->buy_volume = rand(500, 3000);
            $stock->sell_volume = rand(300, 2500);
            $stock->save();

            $company->stock_price = $stock->stock_price;
        }

        // ============================================================
        // 9. COMPANY VALUE UPDATE
        // ============================================================
        $company->company_value = $company->cash + ($company->stock_price * ($stock->total_shares ?? 100000));

        // ============================================================
        // 10. COMPETITOR AI SIMULATION
        // ============================================================
        $competitors = Competitor::all();
        foreach ($competitors as $competitor) {
            $change = (rand(-10, 15) / 10);
            $competitor->market_share = max(0, $competitor->market_share + $change);
            $competitor->cash += rand(-5000, 15000);
            $competitor->save();
        }

        // Adjust player market share relative to competitors
        $totalCompetitorShare = $competitors->sum('market_share');
        $company->market_share = max(0.5, 100 - $totalCompetitorShare);

        // ============================================================
        // 11. ECONOMY CYCLE
        // ============================================================
        $economy = Economy::latest()->first();
        if ($economy) {
            $economy->inflation += (rand(-5, 5) / 10);
            $economy->inflation = max(0, min(15, $economy->inflation));
            $economy->purchasing_power = max(20, min(100, $economy->purchasing_power + rand(-3, 3)));
            $economy->global_confidence = max(10, min(100, $economy->global_confidence + rand(-5, 5)));
            $economy->oil_price = max(30, min(150, $economy->oil_price + rand(-5, 5)));

            // Cycle transitions
            if ($economy->recession_level > 60) {
                $economy->cycle = 'recession';
            } elseif ($economy->recession_level > 40) {
                $economy->cycle = 'slowdown';
            } elseif ($economy->global_confidence > 70) {
                $economy->cycle = 'boom';
            } else {
                $economy->cycle = 'stable';
            }
            $economy->recession_level += rand(-5, 5);
            $economy->recession_level = max(0, min(100, $economy->recession_level));
            $economy->save();
        }

        // ============================================================
        // 12. REPUTATION UPDATE
        // ============================================================
        $reputation = $company->reputations()->latest()->first();
        if ($reputation) {
            if ($profit > 0) {
                $reputation->customer_satisfaction = min(100, $reputation->customer_satisfaction + rand(0, 3));
            } else {
                $reputation->customer_satisfaction = max(0, $reputation->customer_satisfaction - rand(1, 5));
            }
            $reputation->brand_strength = min(100, $reputation->brand_strength + rand(-1, 2));
            $reputation->save();

            $company->public_trust = $reputation->public_trust;
        }

        // ============================================================
        // 13. RANDOM EVENT SYSTEM
        // ============================================================
        $eventMessage = '';
        if (rand(1, 100) <= 30) { // 30% chance for an event
            $events = Event::where('is_active', true)->get();
            if ($events->count() > 0) {
                $randomEvent = $events->random();

                if ($randomEvent->impact_type === 'cash') {
                    $company->cash += $randomEvent->impact_value;
                } elseif ($randomEvent->impact_type === 'reputation') {
                    $company->reputation += $randomEvent->impact_value;
                    $company->reputation = max(0, min(100, $company->reputation));
                }

                $eventMessage = $randomEvent->title . ': ' . $randomEvent->description;

                // Generate news from event
                News::create([
                    'headline' => $randomEvent->title,
                    'content' => $randomEvent->description,
                    'category' => 'event',
                    'popularity' => rand(40, 90),
                    'impact' => $randomEvent->impact_value >= 0 ? 'positive' : 'negative',
                    'turn_number' => ($company->current_year - 1) * 12 + $company->current_month,
                ]);
            }
        }

        // ============================================================
        // 14. BANKRUPTCY CHECK
        // ============================================================
        if ($company->cash < 0) {
            $company->stability = max(0, $company->stability - 10);
            $messages[] = '⚠️ WARNING: Your company is operating at a loss! Stability declining.';
        } else {
            $company->stability = min(100, $company->stability + 1);
        }

        // ============================================================
        // SAVE & RETURN
        // ============================================================
        $company->save();

        $summary = 'Month ' . $company->current_month . ', Year ' . $company->current_year . ' — ';
        $summary .= 'Revenue: $' . number_format($totalRevenue) . ' | Expenses: $' . number_format($totalExpense) . ' | ';
        $summary .= 'Profit: $' . number_format($profit);

        if ($eventMessage) {
            $summary .= ' | 📰 ' . $eventMessage;
        }

        if (count($messages) > 0) {
            $summary .= ' | ' . implode(' | ', $messages);
        }

        return back()->with('event_message', $summary);
    }

    private function advanceLifecycle($product)
    {
        $stages = ['launch', 'growth', 'peak', 'decline', 'obsolete'];
        $currentIndex = array_search($product->lifecycle_stage, $stages);

        // 10% chance to advance lifecycle each turn
        if (rand(1, 100) <= 10 && $currentIndex < count($stages) - 1) {
            $product->lifecycle_stage = $stages[$currentIndex + 1];

            // Adjust demand based on lifecycle
            switch ($product->lifecycle_stage) {
                case 'growth': $product->demand = min(100, $product->demand + 10); break;
                case 'peak': $product->demand = min(100, $product->demand + 5); break;
                case 'decline': $product->demand = max(10, $product->demand - 15); break;
                case 'obsolete': $product->demand = max(0, $product->demand - 30); break;
            }
        }

        // Natural popularity fluctuation
        $product->popularity += rand(-2, 3);
        $product->popularity = max(0, min(100, $product->popularity));
    }
}
