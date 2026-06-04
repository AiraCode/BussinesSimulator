<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Company;
use App\Models\Finance;
use App\Models\Product;
use App\Models\Market;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Competitor;
use App\Models\Event;
use App\Models\Economy;
use App\Models\Technology;
use App\Models\Factory as FactoryModel;
use App\Models\Supplier;
use App\Models\Logistic;
use App\Models\Investor;
use App\Models\Stock;
use App\Models\News;
use App\Models\Legal;
use App\Models\Reputation;
use App\Models\SocialTrend;

class PhaseOneSeeder extends Seeder
{
    public function run(): void
    {
        // ==================== USER & COMPANY ====================
        $user = User::create([
            'name' => 'CEO Player',
            'email' => 'ceo@company.com',
            'password' => Hash::make('password'),
        ]);

        $company = Company::create([
            'user_id' => $user->id,
            'name' => 'Corpora Inc.',
            'cash' => 150000.00,
            'debt' => 0.00,
            'reputation' => 60,
            'stock_price' => 15.50,
            'market_share' => 5.20,
            'public_trust' => 70,
            'innovation_score' => 20,
            'corruption_level' => 5,
            'sustainability_score' => 55,
            'company_value' => 250000.00,
            'stability' => 85,
        ]);

        // ==================== FINANCE ====================
        Finance::create([
            'company_id' => $company->id,
            'revenue' => 25000.00,
            'expense' => 18000.00,
            'profit' => 7000.00,
            'tax' => 1400.00,
            'cashflow' => 5600.00,
            'operating_cost' => 12000.00,
            'networth' => 250000.00,
        ]);

        // ==================== DEPARTMENTS ====================
        $deptRD = Department::create(['company_id' => $company->id, 'name' => 'Research & Development', 'level' => 2, 'efficiency' => 85]);
        $deptMkt = Department::create(['company_id' => $company->id, 'name' => 'Marketing', 'level' => 1, 'efficiency' => 75]);
        $deptOps = Department::create(['company_id' => $company->id, 'name' => 'Operations', 'level' => 1, 'efficiency' => 80]);
        Department::create(['company_id' => $company->id, 'name' => 'Human Resources', 'level' => 1, 'efficiency' => 70]);

        // ==================== EMPLOYEES ====================
        Employee::create(['company_id' => $company->id, 'name' => 'Dr. Alan Turing', 'role' => 'Lead Engineer', 'salary' => 8000, 'morale' => 80, 'productivity' => 90, 'burnout' => 10]);
        Employee::create(['company_id' => $company->id, 'name' => 'Sarah Connor', 'role' => 'Marketing Manager', 'salary' => 6500, 'morale' => 70, 'productivity' => 85, 'burnout' => 15]);
        Employee::create(['company_id' => $company->id, 'name' => 'James Park', 'role' => 'Factory Supervisor', 'salary' => 5500, 'morale' => 75, 'productivity' => 80, 'burnout' => 5]);
        Employee::create(['company_id' => $company->id, 'name' => 'Lisa Zhang', 'role' => 'Financial Analyst', 'salary' => 6000, 'morale' => 82, 'productivity' => 88, 'burnout' => 8]);
        Employee::create(['company_id' => $company->id, 'name' => 'Mike Johnson', 'role' => 'HR Coordinator', 'salary' => 4500, 'morale' => 65, 'productivity' => 70, 'burnout' => 20]);

        // ==================== PRODUCTS ====================
        Product::create([
            'company_id' => $company->id, 'name' => 'Quantum Smartphone v1', 'category' => 'Electronics',
            'quality' => 75, 'price' => 699.00, 'popularity' => 40, 'production_cost' => 350.00,
            'demand' => 60, 'lifecycle_stage' => 'growth', 'technology_level' => 1, 'brand_strength' => 25,
        ]);
        Product::create([
            'company_id' => $company->id, 'name' => 'Quantum Laptop', 'category' => 'Electronics',
            'quality' => 85, 'price' => 1299.00, 'popularity' => 50, 'production_cost' => 800.00,
            'demand' => 70, 'lifecycle_stage' => 'launch', 'technology_level' => 2, 'brand_strength' => 30,
        ]);

        // ==================== MARKET ====================
        Market::create([
            'industry_name' => 'Consumer Electronics', 'market_size' => 5000000.00,
            'growth_rate' => 3.5, 'trend' => 'upward', 'competition_level' => 80,
            'customer_interest' => 85, 'regional_demand' => 'domestic',
        ]);

        // ==================== COMPETITORS ====================
        Competitor::create(['name' => 'Apex Corp', 'market_share' => 18.5, 'aggressiveness' => 80, 'cash' => 500000]);
        Competitor::create(['name' => 'NovaTech Industries', 'market_share' => 12.0, 'aggressiveness' => 60, 'cash' => 300000]);
        Competitor::create(['name' => 'Zenith Global', 'market_share' => 25.0, 'aggressiveness' => 45, 'cash' => 800000]);

        // ==================== ECONOMY ====================
        Economy::create([
            'inflation' => 2.8, 'recession_level' => 15, 'interest_rate' => 4.5,
            'oil_price' => 72.50, 'purchasing_power' => 78, 'unemployment_rate' => 5.2,
            'global_confidence' => 65, 'cycle' => 'stable',
        ]);

        // ==================== TECHNOLOGIES ====================
        Technology::create(['technology_name' => 'Advanced Manufacturing', 'level' => 1, 'unlock_cost' => 15000, 'efficiency_bonus' => 10, 'automation_bonus' => 5, 'research_time' => 3, 'description' => 'Improves factory efficiency and reduces production cost.']);
        Technology::create(['technology_name' => 'AI-Powered Analytics', 'level' => 2, 'unlock_cost' => 25000, 'efficiency_bonus' => 15, 'automation_bonus' => 10, 'research_time' => 5, 'description' => 'Better demand forecasting and market insights.']);
        Technology::create(['technology_name' => 'Green Energy Systems', 'level' => 1, 'unlock_cost' => 20000, 'efficiency_bonus' => 8, 'automation_bonus' => 0, 'research_time' => 4, 'description' => 'Reduces energy costs and improves sustainability score.']);
        Technology::create(['technology_name' => 'Cybersecurity Suite', 'level' => 1, 'unlock_cost' => 12000, 'efficiency_bonus' => 5, 'automation_bonus' => 0, 'research_time' => 2, 'description' => 'Protects against cyber attacks and data breaches.']);
        Technology::create(['technology_name' => 'Supply Chain Optimization', 'level' => 1, 'unlock_cost' => 18000, 'efficiency_bonus' => 12, 'automation_bonus' => 8, 'research_time' => 4, 'description' => 'Reduces shipping costs and improves delivery speed.']);

        // ==================== FACTORY ====================
        FactoryModel::create([
            'company_id' => $company->id, 'factory_name' => 'Main Assembly Plant',
            'production_speed' => 1, 'efficiency' => 75, 'maintenance_cost' => 8000,
            'worker_capacity' => 100, 'energy_usage' => 250,
        ]);

        // ==================== SUPPLIERS ====================
        Supplier::create(['supplier_name' => 'SteelWorks Ltd.', 'reliability' => 90, 'material_cost' => 45.00, 'shipping_time' => 2, 'quality_level' => 4, 'disruption_risk' => 8]);
        Supplier::create(['supplier_name' => 'ChipMakers Asia', 'reliability' => 75, 'material_cost' => 120.00, 'shipping_time' => 5, 'quality_level' => 5, 'disruption_risk' => 25]);
        Supplier::create(['supplier_name' => 'BudgetParts Co.', 'reliability' => 85, 'material_cost' => 25.00, 'shipping_time' => 3, 'quality_level' => 2, 'disruption_risk' => 12]);

        // ==================== LOGISTICS ====================
        Logistic::create([
            'company_id' => $company->id, 'shipping_cost' => 12.50,
            'delivery_speed' => 3.0, 'warehouse_capacity' => 5000,
            'transportation_efficiency' => 72,
        ]);

        // ==================== INVESTORS ====================
        Investor::create(['investor_name' => 'Horizon Ventures', 'confidence' => 70, 'shares_owned' => 15000, 'risk_tolerance' => 'high', 'investment_value' => 50000]);
        Investor::create(['investor_name' => 'BlueChip Capital', 'confidence' => 55, 'shares_owned' => 8000, 'risk_tolerance' => 'low', 'investment_value' => 25000]);

        // ==================== STOCK ====================
        Stock::create([
            'company_id' => $company->id, 'stock_price' => 15.50,
            'volatility' => 25, 'market_sentiment' => 'neutral',
            'total_shares' => 100000, 'buy_volume' => 1200, 'sell_volume' => 800,
        ]);

        // ==================== NEWS ====================
        News::create(['headline' => 'Corpora Inc. Enters the Market', 'content' => 'A new player has entered the Consumer Electronics industry with ambitious plans.', 'category' => 'market', 'popularity' => 60, 'impact' => 'positive', 'turn_number' => 1]);
        News::create(['headline' => 'Global Chip Shortage Easing', 'content' => 'Semiconductor supply chains are slowly recovering, reducing production costs for electronics manufacturers.', 'category' => 'economy', 'popularity' => 80, 'impact' => 'positive', 'turn_number' => 1]);

        // ==================== REPUTATION ====================
        Reputation::create([
            'company_id' => $company->id, 'public_trust' => 70,
            'customer_satisfaction' => 65, 'media_sentiment' => 'neutral',
            'brand_strength' => 30, 'controversy_level' => 5,
        ]);

        // ==================== EVENTS ====================
        Event::create(['title' => 'Economic Boom', 'description' => 'Consumer confidence is high. Market demand increases by 15%.', 'impact_type' => 'cash', 'impact_value' => 30000]);
        Event::create(['title' => 'PR Scandal Avoided', 'description' => 'Your legal team successfully navigated a potential scandal.', 'impact_type' => 'reputation', 'impact_value' => 10]);
        Event::create(['title' => 'Supply Chain Disruption', 'description' => 'A major supplier went bankrupt, causing production delays and costs.', 'impact_type' => 'cash', 'impact_value' => -20000]);
        Event::create(['title' => 'Viral Product Review', 'description' => 'An influencer gave your product a glowing review. Sales spike!', 'impact_type' => 'cash', 'impact_value' => 15000]);
        Event::create(['title' => 'Employee Strike Threat', 'description' => 'Workers demand better wages. Morale drops if ignored.', 'impact_type' => 'reputation', 'impact_value' => -15]);
        Event::create(['title' => 'Government Tax Incentive', 'description' => 'New tax policy reduces operating costs for tech companies.', 'impact_type' => 'cash', 'impact_value' => 10000]);
        Event::create(['title' => 'Cyber Attack', 'description' => 'Hackers breached your systems. Reputation and cash impacted.', 'impact_type' => 'cash', 'impact_value' => -25000]);
        Event::create(['title' => 'Market Crash', 'description' => 'A sudden market downturn. Stock prices fall across the board.', 'impact_type' => 'reputation', 'impact_value' => -20]);

        // ==================== SOCIAL TRENDS ====================
        SocialTrend::create(['trend_name' => 'Eco-Friendly Products', 'popularity' => 75, 'industry_effect' => 'positive', 'duration' => 8]);
        SocialTrend::create(['trend_name' => 'Remote Work Culture', 'popularity' => 60, 'industry_effect' => 'neutral', 'duration' => 12]);
    }
}
