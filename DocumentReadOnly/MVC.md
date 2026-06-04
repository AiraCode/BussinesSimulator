MODEL
1. Company
Tujuan:Menyimpan data utama perusahaan pemain.
Isi:
nama perusahaan
cash
debt
reputation
stock_price
market_share
public_trust
innovation_score
corruption_level
sustainability_score
employee_count
company_value
stability
2. Employee
Tujuan:Menyimpan seluruh data karyawan.
Isi:
nama
umur
posisi
departemen
salary
morale
burnout
loyalty
productivity
personality
ambition
work ethic
stress level
3. Department
Tujuan:Mengelompokkan divisi perusahaan.
Isi:
nama departemen
budget
efficiency
employee_count
workload
4. Product
Tujuan:Menyimpan data produk perusahaan.
Isi:
nama produk
kategori
quality
price
popularity
production_cost
demand
lifecycle_stage
technology_level
brand_strength
5. Finance
Tujuan:Menyimpan laporan dan data finansial.
Isi:
revenue
expense
profit
tax
investment
loan
cashflow
operating_cost
networth
6. Market
Tujuan:Menyimpan kondisi pasar.
Isi:
industry_name
market_size
growth_rate
trend
competition_level
customer_interest
regional_demand
7. Competitor
Tujuan:Menyimpan data perusahaan AI/pesaing.
Isi:
company_name
cash
reputation
market_share
aggression_level
innovation_level
expansion_rate
strategy_type
8. Economy
Tujuan:Menyimpan kondisi ekonomi dunia.
Isi:
inflation
recession_level
interest_rate
oil_price
purchasing_power
unemployment_rate
global_confidence
9. Event
Tujuan:Menyimpan seluruh event game.
Isi:
title
description
event_type
severity
effect
target_company
duration
10. News
Tujuan:Menyimpan berita dunia game.
Isi:
headline
content
category
popularity
impact
11. Technology
Tujuan:Mengatur perkembangan teknologi.
Isi:
technology_name
level
unlock_cost
efficiency_bonus
automation_bonus
research_time
12. Research
Tujuan:Menyimpan progress research perusahaan.
Isi:
active_research
progress
completion_date
assigned_budget
13. Investor
Tujuan:Menyimpan data investor.
Isi:
investor_name
confidence
shares_owned
risk_tolerance
investment_value
14. Stock
Tujuan:Mengatur saham perusahaan.
Isi:
stock_price
volatility
market_sentiment
total_shares
buy_volume
sell_volume
15. Supplier
Tujuan:Menyimpan data supplier.
Isi:
supplier_name
reliability
material_cost
shipping_time
quality_level
disruption_risk
16. Factory
Tujuan:Mengatur produksi perusahaan.
Isi:
factory_name
production_speed
efficiency
maintenance_cost
worker_capacity
energy_usage
17. Logistics
Tujuan:Mengatur distribusi barang.
Isi:
shipping_cost
delivery_speed
warehouse_capacity
transportation_efficiency
18. Legal
Tujuan:Mengatur masalah hukum perusahaan.
Isi:
lawsuit
compliance_level
corruption_case
legal_risk
patent_issue
government_pressure
19. Reputation
Tujuan:Mengatur reputasi perusahaan.
Isi:
public_trust
customer_satisfaction
media_sentiment
brand_strength
controversy_level
20. SocialTrend
Tujuan:Menyimpan tren masyarakat.
Isi:
trend_name
popularity
industry_effect
duration
VIEW
1. Dashboard
Tujuan:Halaman utama pemain.
Isi:
cash
revenue
profit
debt
stock_price
reputation
employee morale
market share
live news
quick action
grafik perusahaan
2. Finance View
Tujuan:Menampilkan kondisi keuangan perusahaan.
Isi:
laporan keuangan
revenue chart
expense chart
debt
loan
tax
investor funding
budget allocation
3. HR View
Tujuan:Mengatur karyawan.
Isi:
employee list
morale
burnout
loyalty
productivity
recruitment
salary setting
training
4. Department View
Tujuan:Mengatur divisi perusahaan.
Isi:
daftar departemen
workload
efficiency
budget
employee count
5. Product View
Tujuan:Mengatur produk perusahaan.
Isi:
product list
quality
demand
popularity
lifecycle
production cost
pricing
branding
6. Market View
Tujuan:Melihat kondisi pasar.
Isi:
market trend
competitor ranking
market share
customer demand
industry growth
7. Competitor View
Tujuan:Melihat pesaing.
Isi:
competitor company
market position
reputation
strategy
product comparison
8. Economy View
Tujuan:Melihat ekonomi global.
Isi:
inflation
recession
oil price
purchasing power
global confidence
9. Technology View
Tujuan:Mengatur research dan teknologi.
Isi:
technology tree
active research
automation
AI technology
cybersecurity
10. Factory View
Tujuan:Mengatur produksi.
Isi:
production speed
machine efficiency
worker capacity
maintenance
energy usage
11. Logistics View
Tujuan:Mengatur distribusi.
Isi:
shipping
warehouse
delivery speed
transportation cost
12. Investor View
Tujuan:Mengatur hubungan investor.
Isi:
investor confidence
stock graph
shareholder data
market sentiment
13. Stock View
Tujuan:Menampilkan performa saham.
Isi:
stock price
volatility
buy/sell activity
market trend
14. Media & Reputation View
Tujuan:Mengatur citra perusahaan.
Isi:
public trust
social media trend
scandals
news
customer reviews
PR campaign
15. Legal View
Tujuan:Mengatur masalah hukum.
Isi:
lawsuits
compliance
patent issues
corruption cases
government pressure
16. Event View
Tujuan:Menampilkan event dunia game.
Isi:
current events
crisis
opportunity
global events
company incidents
17. World View
Tujuan:Melihat kondisi dunia game.
Isi:
world economy
geopolitical issues
social trends
industry evolution
CONTROLLER
1. CompanyController
Tujuan:Mengatur perusahaan pemain.
Mencakup:
Company
Reputation
Department
2. FinanceController
Tujuan:Mengatur keuangan perusahaan.
Mencakup:
Finance
Loan
Investor
Stock
3. EmployeeController
Tujuan:Mengatur seluruh karyawan.
Mencakup:
Employee
Department
4. ProductController
Tujuan:Mengatur produk perusahaan.
Mencakup:
Product
Market
Reputation
5. MarketController
Tujuan:Mengatur kondisi pasar.
Mencakup:
Market
Competitor
SocialTrend
6. EconomyController
Tujuan:Mengatur ekonomi dunia.
Mencakup:
Economy
Market
Event
7. TechnologyController
Tujuan:Mengatur research dan teknologi.
Mencakup:
Technology
Research
8. FactoryController
Tujuan:Mengatur produksi perusahaan.
Mencakup:
Factory
Supplier
Logistics
9. LogisticsController
Tujuan:Mengatur distribusi dan pengiriman.
Mencakup:
Logistics
Supplier
10. InvestorController
Tujuan:Mengatur investor dan saham.
Mencakup:
Investor
Stock
Finance
11. MediaController
Tujuan:Mengatur media dan reputasi perusahaan.
Mencakup:
News
Reputation
Event
12. LegalController
Tujuan:Mengatur masalah hukum.
Mencakup:
Legal
Company
13. EventController
Tujuan:Mengatur seluruh event game.
Mencakup:
Event
News
Economy
14. WorldController
Tujuan:Mengatur simulasi dunia game.
Mencakup:
Economy
Market
SocialTrend
Event