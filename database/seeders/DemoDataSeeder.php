<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Department;
use App\Models\Team;
use App\Models\Company;
use App\Models\LeadSource;
use App\Models\Lead;
use App\Models\Contact;
use App\Models\Customer;
use App\Models\ProductCategory;
use App\Models\Product;
use App\Models\PipelineStage;
use App\Models\Deal;
use App\Models\Opportunity;
use App\Models\Task;
use App\Models\Activity;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\EmailTemplate;
use App\Models\Setting;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $salesDept = Department::create(['name' => 'Sales', 'description' => 'Sales and business development']);
        $supportDept = Department::create(['name' => 'Support', 'description' => 'Customer support and success']);
        $financeDept = Department::create(['name' => 'Finance', 'description' => 'Billing and accounting']);

        $admin = User::create([
            'name' => 'System Admin',
            'email' => 'admin@crm.test',
            'password' => Hash::make('Password@123'),
            'phone' => '+1 555-0100',
            'job_title' => 'System Administrator',
            'department_id' => $salesDept->id,
            'is_active' => true,
            'must_change_password' => true,
            'timezone' => 'Asia/Karachi',
        ]);
        $admin->assignRole('Super Admin');

        $manager = User::create([
            'name' => 'Sarah Johnson',
            'email' => 'manager@crm.test',
            'password' => Hash::make('Password@123'),
            'phone' => '+1 555-0101',
            'job_title' => 'Sales Manager',
            'department_id' => $salesDept->id,
            'is_active' => true,
            'must_change_password' => true,
            'timezone' => 'Asia/Karachi',
        ]);
        $manager->assignRole('Sales Manager');

        $rep = User::create([
            'name' => 'Mike Carter',
            'email' => 'sales@crm.test',
            'password' => Hash::make('Password@123'),
            'phone' => '+1 555-0102',
            'job_title' => 'Sales Representative',
            'department_id' => $salesDept->id,
            'is_active' => true,
            'must_change_password' => true,
            'timezone' => 'Asia/Karachi',
        ]);
        $rep->assignRole('Sales Representative');

        $support = User::create([
            'name' => 'Emma Wilson',
            'email' => 'support@crm.test',
            'password' => Hash::make('Password@123'),
            'phone' => '+1 555-0103',
            'job_title' => 'Support Agent',
            'department_id' => $supportDept->id,
            'is_active' => true,
            'must_change_password' => true,
            'timezone' => 'Asia/Karachi',
        ]);
        $support->assignRole('Support Agent');

        $accountant = User::create([
            'name' => 'David Lee',
            'email' => 'accountant@crm.test',
            'password' => Hash::make('Password@123'),
            'phone' => '+1 555-0104',
            'job_title' => 'Accountant',
            'department_id' => $financeDept->id,
            'is_active' => true,
            'must_change_password' => true,
            'timezone' => 'Asia/Karachi',
        ]);
        $accountant->assignRole('Accountant');

        $team = Team::create(['name' => 'Sales Team A', 'description' => 'Primary sales team', 'department_id' => $salesDept->id, 'manager_id' => $manager->id]);
        $manager->update(['team_id' => $team->id]);
        $rep->update(['team_id' => $team->id]);

        $sources = collect(['Website','Referral','Social Media','Cold Call','Email Campaign','Trade Show'])->map(fn($n) => LeadSource::create(['name'=>$n]));

        $acme = Company::create(['name'=>'Acme Corporation','industry'=>'Technology','website'=>'https://acme.example.com','phone'=>'+1 555-1000','email'=>'info@acme.example.com','city'=>'New York','country'=>'USA','owner_id'=>$manager->id]);
        $globex = Company::create(['name'=>'Globex Solutions','industry'=>'Software','website'=>'https://globex.example.com','phone'=>'+1 555-2000','email'=>'hello@globex.example.com','city'=>'San Francisco','country'=>'USA','owner_id'=>$rep->id]);
        $initech = Company::create(['name'=>'Initech Services','industry'=>'Finance','website'=>'https://initech.example.com','phone'=>'+1 555-3000','email'=>'contact@initech.example.com','city'=>'Chicago','country'=>'USA','owner_id'=>$manager->id]);

        $lead1 = Lead::create(['first_name'=>'John','last_name'=>'Miller','email'=>'john.miller@acme.example.com','phone'=>'+1 555-1111','company_name'=>'Acme Corporation','company_id'=>$acme->id,'lead_source_id'=>$sources[0]->id,'assigned_to'=>$rep->id,'created_by'=>$manager->id,'status'=>'new','score'=>65,'estimated_value'=>15000,'next_follow_up'=>now()->addDays(2)->toDateString(),'position'=>'IT Director','city'=>'New York','country'=>'USA','notes'=>'Interested in CRM implementation.']);
        $lead2 = Lead::create(['first_name'=>'Lisa','last_name'=>'Wong','email'=>'lisa.wong@globex.example.com','phone'=>'+1 555-2222','company_name'=>'Globex Solutions','company_id'=>$globex->id,'lead_source_id'=>$sources[1]->id,'assigned_to'=>$rep->id,'created_by'=>$manager->id,'status'=>'contacted','score'=>75,'estimated_value'=>25000,'next_follow_up'=>now()->addDays(1)->toDateString(),'position'=>'Operations Manager','city'=>'San Francisco','country'=>'USA']);
        $lead3 = Lead::create(['first_name'=>'Robert','last_name'=>'Brown','email'=>'robert.brown@initech.example.com','phone'=>'+1 555-3333','company_name'=>'Initech Services','company_id'=>$initech->id,'lead_source_id'=>$sources[3]->id,'assigned_to'=>$manager->id,'created_by'=>$admin->id,'status'=>'qualified','score'=>85,'estimated_value'=>40000,'next_follow_up'=>now()->addDays(3)->toDateString(),'position'=>'CTO','city'=>'Chicago','country'=>'USA']);
        $lead4 = Lead::create(['first_name'=>'Nina','last_name'=>'Patel','email'=>'nina.patel@example.com','phone'=>'+1 555-4444','company_name'=>'Bright Media','lead_source_id'=>$sources[2]->id,'assigned_to'=>$rep->id,'created_by'=>$manager->id,'status'=>'lost','score'=>30,'estimated_value'=>8000,'city'=>'Austin','country'=>'USA']);

        $customer1 = Customer::create(['name'=>'Acme Corporation','type'=>'business','email'=>'billing@acme.example.com','phone'=>'+1 555-1000','company_id'=>$acme->id,'owner_id'=>$manager->id,'category'=>'VIP','industry'=>'Technology','website'=>'https://acme.example.com','city'=>'New York','country'=>'USA','status'=>'active','tax_number'=>'US-ACME-001']);
        $customer2 = Customer::create(['name'=>'Globex Solutions','type'=>'business','email'=>'accounts@globex.example.com','phone'=>'+1 555-2000','company_id'=>$globex->id,'owner_id'=>$rep->id,'category'=>'Regular','industry'=>'Software','website'=>'https://globex.example.com','city'=>'San Francisco','country'=>'USA','status'=>'active','tax_number'=>'US-GLX-002']);
        $customer3 = Customer::create(['name'=>'Initech Services','type'=>'business','email'=>'finance@initech.example.com','phone'=>'+1 555-3000','company_id'=>$initech->id,'owner_id'=>$manager->id,'category'=>'Prospect','industry'=>'Finance','city'=>'Chicago','country'=>'USA','status'=>'active']);

        $contact1 = Contact::create(['first_name'=>'John','last_name'=>'Miller','email'=>'john.miller@acme.example.com','phone'=>'+1 555-1111','designation'=>'IT Director','company_id'=>$acme->id,'customer_id'=>$customer1->id,'owner_id'=>$manager->id,'city'=>'New York','country'=>'USA']);
        $contact2 = Contact::create(['first_name'=>'Emily','last_name'=>'Stone','email'=>'emily.stone@acme.example.com','phone'=>'+1 555-1112','designation'=>'Procurement Manager','company_id'=>$acme->id,'customer_id'=>$customer1->id,'owner_id'=>$manager->id,'city'=>'New York','country'=>'USA']);
        $contact3 = Contact::create(['first_name'=>'Lisa','last_name'=>'Wong','email'=>'lisa.wong@globex.example.com','phone'=>'+1 555-2222','designation'=>'Operations Manager','company_id'=>$globex->id,'customer_id'=>$customer2->id,'owner_id'=>$rep->id,'city'=>'San Francisco','country'=>'USA']);

        $cat1 = ProductCategory::create(['name'=>'Software','description'=>'Software products and licenses']);
        $cat2 = ProductCategory::create(['name'=>'Services','description'=>'Professional services']);

        $p1 = Product::create(['name'=>'CRM Basic Plan','sku'=>'CRM-BASIC','category_id'=>$cat1->id,'type'=>'service','price'=>999,'cost'=>300,'tax_rate'=>10,'unit'=>'month','description'=>'Basic CRM subscription for small teams']);
        $p2 = Product::create(['name'=>'CRM Pro Plan','sku'=>'CRM-PRO','category_id'=>$cat1->id,'type'=>'service','price'=>2499,'cost'=>700,'tax_rate'=>10,'unit'=>'month','description'=>'Advanced CRM subscription']);
        $p3 = Product::create(['name'=>'Implementation Service','sku'=>'SRV-IMPL','category_id'=>$cat2->id,'type'=>'service','price'=>1500,'cost'=>500,'tax_rate'=>10,'unit'=>'project','description'=>'Setup and onboarding service']);
        $p4 = Product::create(['name'=>'Support Package','sku'=>'SRV-SUP','category_id'=>$cat2->id,'type'=>'service','price'=>500,'cost'=>150,'tax_rate'=>10,'unit'=>'month','description'=>'Priority support package']);

        $s1 = PipelineStage::create(['name'=>'Prospecting','position'=>1,'color'=>'#6c757d','probability'=>10]);
        $s2 = PipelineStage::create(['name'=>'Qualification','position'=>2,'color'=>'#0dcaf0','probability'=>25]);
        $s3 = PipelineStage::create(['name'=>'Proposal','position'=>3,'color'=>'#0d6efd','probability'=>50]);
        $s4 = PipelineStage::create(['name'=>'Negotiation','position'=>4,'color'=>'#f59e0b','probability'=>75]);
        $s5 = PipelineStage::create(['name'=>'Won','position'=>5,'color'=>'#198754','probability'=>100,'is_won'=>true]);
        $s6 = PipelineStage::create(['name'=>'Lost','position'=>6,'color'=>'#dc3545','probability'=>0,'is_lost'=>true]);

        $deal1 = Deal::create(['title'=>'Acme CRM Implementation','company_id'=>$acme->id,'contact_id'=>$contact1->id,'customer_id'=>$customer1->id,'pipeline_stage_id'=>$s3->id,'owner_id'=>$manager->id,'created_by'=>$manager->id,'value'=>12000,'currency'=>'USD','probability'=>50,'expected_close_date'=>now()->addDays(14)->toDateString(),'status'=>'open','notes'=>'Proposal sent, awaiting feedback.']);
        $deal2 = Deal::create(['title'=>'Globex Pro Subscription','company_id'=>$globex->id,'contact_id'=>$contact3->id,'customer_id'=>$customer2->id,'pipeline_stage_id'=>$s4->id,'owner_id'=>$rep->id,'created_by'=>$manager->id,'value'=>24990,'currency'=>'USD','probability'=>75,'expected_close_date'=>now()->addDays(7)->toDateString(),'status'=>'open']);
        $deal3 = Deal::create(['title'=>'Initech Support Package','company_id'=>$initech->id,'customer_id'=>$customer3->id,'pipeline_stage_id'=>$s2->id,'owner_id'=>$rep->id,'created_by'=>$manager->id,'value'=>6000,'currency'=>'USD','probability'=>25,'expected_close_date'=>now()->addDays(30)->toDateString(),'status'=>'open']);
        $deal4 = Deal::create(['title'=>'Acme Annual Renewal','company_id'=>$acme->id,'contact_id'=>$contact2->id,'customer_id'=>$customer1->id,'pipeline_stage_id'=>$s5->id,'owner_id'=>$manager->id,'created_by'=>$admin->id,'value'=>18000,'currency'=>'USD','probability'=>100,'expected_close_date'=>now()->subDays(10)->toDateString(),'actual_close_date'=>now()->subDays(8)->toDateString(),'status'=>'won']);
        $deal5 = Deal::create(['title'=>'Old Lead Deal','company_id'=>$globex->id,'customer_id'=>$customer2->id,'pipeline_stage_id'=>$s6->id,'owner_id'=>$rep->id,'created_by'=>$manager->id,'value'=>5000,'currency'=>'USD','probability'=>0,'expected_close_date'=>now()->subDays(20)->toDateString(),'actual_close_date'=>now()->subDays(15)->toDateString(),'status'=>'lost','lost_reason'=>'Budget constraints']);

        Opportunity::create(['name'=>'Acme Upsell - Pro Plan','customer_id'=>$customer1->id,'owner_id'=>$manager->id,'product_id'=>$p2->id,'expected_revenue'=>24990,'probability'=>60,'expected_close_date'=>now()->addDays(20)->toDateString(),'stage'=>'proposal','status'=>'open','next_step'=>'Schedule demo']);
        Opportunity::create(['name'=>'Globex Support Renewal','customer_id'=>$customer2->id,'owner_id'=>$rep->id,'product_id'=>$p4->id,'expected_revenue'=>6000,'probability'=>80,'expected_close_date'=>now()->addDays(10)->toDateString(),'stage'=>'negotiation','status'=>'open','next_step'=>'Send renewal quote']);

        Task::create(['title'=>'Call John Miller about proposal','description'=>'Follow up on the CRM proposal sent last week.','assigned_to'=>$rep->id,'created_by'=>$manager->id,'related_type'=>Lead::class,'related_id'=>$lead1->id,'priority'=>'high','status'=>'pending','due_date'=>now()->addDays(1)->toDateString(),'reminder_at'=>now()->addHours(20)]);
        Task::create(['title'=>'Prepare Globex quote','description'=>'Prepare pricing quote for Pro plan.','assigned_to'=>$rep->id,'created_by'=>$manager->id,'related_type'=>Deal::class,'related_id'=>$deal2->id,'priority'=>'urgent','status'=>'in_progress','due_date'=>now()->toDateString()]);
        Task::create(['title'=>'Send monthly report','description'=>'Compile sales report for management.','assigned_to'=>$manager->id,'created_by'=>$admin->id,'related_type'=>Customer::class,'related_id'=>$customer1->id,'priority'=>'medium','status'=>'pending','due_date'=>now()->addDays(3)->toDateString()]);
        Task::create(['title'=>'Onboard Acme team','description'=>'Schedule onboarding session.','assigned_to'=>$manager->id,'created_by'=>$admin->id,'related_type'=>Customer::class,'related_id'=>$customer1->id,'priority'=>'medium','status'=>'completed','due_date'=>now()->subDays(2)->toDateString(),'completed_at'=>now()->subDay()]);

        Activity::create(['subject'=>'Intro call with John Miller','type'=>'call','description'=>'Discussed requirements and timeline.','related_type'=>Lead::class,'related_id'=>$lead1->id,'user_id'=>$rep->id,'assigned_to'=>$rep->id,'scheduled_at'=>now()->subDays(2),'completed_at'=>now()->subDays(2),'duration_minutes'=>30,'outcome'=>'Positive','status'=>'completed']);
        Activity::create(['subject'=>'Demo meeting with Globex','type'=>'meeting','description'=>'Product demo for operations team.','related_type'=>Deal::class,'related_id'=>$deal2->id,'user_id'=>$manager->id,'assigned_to'=>$manager->id,'scheduled_at'=>now()->addDays(2)->setHour(10),'status'=>'planned','duration_minutes'=>60]);
        Activity::create(['subject'=>'Follow-up email to Initech','type'=>'email','description'=>'Sent pricing details and case studies.','related_type'=>Customer::class,'related_id'=>$customer3->id,'user_id'=>$rep->id,'assigned_to'=>$rep->id,'scheduled_at'=>now()->subDay(),'completed_at'=>now()->subDay(),'status'=>'completed']);

        $quote = Quotation::create(['quote_number'=>Quotation::nextNumber(),'customer_id'=>$customer1->id,'deal_id'=>$deal1->id,'created_by'=>$manager->id,'subject'=>'Acme CRM Implementation Quote','issue_date'=>now()->toDateString(),'valid_until'=>now()->addDays(14)->toDateString(),'status'=>'sent','discount_mode'=>'percent','discount_value'=>5,'tax_rate'=>10,'currency'=>'USD','terms'=>'Payment due within 14 days of acceptance.','notes'=>'Includes onboarding.']);
        QuotationItem::create(['quotation_id'=>$quote->id,'product_id'=>$p2->id,'description'=>'CRM Pro Plan (12 months)','quantity'=>1,'unit_price'=>2499,'tax_rate'=>10,'line_total'=>2499,'sort_order'=>1]);
        QuotationItem::create(['quotation_id'=>$quote->id,'product_id'=>$p3->id,'description'=>'Implementation Service','quantity'=>1,'unit_price'=>1500,'tax_rate'=>10,'line_total'=>1500,'sort_order'=>2]);
        $subtotal = 3999; $discount = $subtotal * 0.05; $taxable = $subtotal - $discount; $tax = $taxable * 0.10;
        $quote->update(['subtotal'=>$subtotal,'tax_amount'=>$tax,'total'=>$taxable+$tax]);

        $invoice = Invoice::create(['invoice_number'=>Invoice::nextNumber(),'customer_id'=>$customer1->id,'quotation_id'=>$quote->id,'deal_id'=>$deal4->id,'created_by'=>$accountant->id,'subject'=>'Acme Annual Renewal Invoice','issue_date'=>now()->subDays(10)->toDateString(),'due_date'=>now()->addDays(20)->toDateString(),'status'=>'paid','discount_mode'=>'fixed','discount_value'=>0,'tax_rate'=>10,'currency'=>'USD','terms'=>'Thank you for your business.','paid_at'=>now()->subDays(5)]);
        InvoiceItem::create(['invoice_id'=>$invoice->id,'product_id'=>$p2->id,'description'=>'CRM Pro Plan (Annual)','quantity'=>1,'unit_price'=>18000,'tax_rate'=>10,'line_total'=>18000,'sort_order'=>1]);
        $invSubtotal = 18000; $invTax = $invSubtotal * 0.10;
        $invoice->update(['subtotal'=>$invSubtotal,'tax_amount'=>$invTax,'total'=>$invSubtotal+$invTax,'amount_paid'=>$invSubtotal+$invTax]);

        $invoice2 = Invoice::create(['invoice_number'=>Invoice::nextNumber(),'customer_id'=>$customer2->id,'created_by'=>$accountant->id,'subject'=>'Globex Services','issue_date'=>now()->subDays(5)->toDateString(),'due_date'=>now()->addDays(10)->toDateString(),'status'=>'sent','discount_mode'=>'fixed','discount_value'=>0,'tax_rate'=>10,'currency'=>'USD']);
        InvoiceItem::create(['invoice_id'=>$invoice2->id,'product_id'=>$p4->id,'description'=>'Support Package (3 months)','quantity'=>3,'unit_price'=>500,'tax_rate'=>10,'line_total'=>1500,'sort_order'=>1]);
        $invoice2->update(['subtotal'=>1500,'tax_amount'=>150,'total'=>1650]);

        $ticket = Ticket::create(['ticket_number'=>Ticket::nextNumber(),'subject'=>'Cannot access dashboard report','description'=>'Customer reports an error when opening sales reports.','customer_id'=>$customer1->id,'contact_id'=>$contact1->id,'assigned_to'=>$support->id,'created_by'=>$support->id,'department'=>'Support','priority'=>'high','status'=>'open','due_at'=>now()->addDay()]);
        TicketComment::create(['ticket_id'=>$ticket->id,'user_id'=>$support->id,'body'=>'Received the report. Investigating now.','is_internal'=>false]);
        Ticket::create(['ticket_number'=>Ticket::nextNumber(),'subject'=>'Invoice copy request','description'=>'Please resend the latest invoice.','customer_id'=>$customer2->id,'contact_id'=>$contact3->id,'assigned_to'=>$support->id,'created_by'=>$accountant->id,'department'=>'Finance','priority'=>'low','status'=>'resolved','resolved_at'=>now()->subDay()]);

        EmailTemplate::create(['name'=>'Welcome Lead','subject'=>'Thanks for your interest in {{company_name}}','body'=>"Hi {{name}},\n\nThank you for reaching out to us. Our team will contact you shortly.\n\nBest regards,\n{{sender_name}}",'category'=>'lead','created_by'=>$admin->id]);
        EmailTemplate::create(['name'=>'Invoice Reminder','subject'=>'Invoice {{invoice_number}} reminder','body'=>"Hi {{name}},\n\nThis is a friendly reminder that invoice {{invoice_number}} is due on {{due_date}}.\n\nThank you.",'category'=>'invoice','created_by'=>$admin->id]);

        $settings = [
            ['key'=>'company_name','value'=>'Creative Brights Technology','group'=>'general'],
            ['key'=>'company_email','value'=>'info@creativebright.example','group'=>'general'],
            ['key'=>'company_phone','value'=>'+1 555-0000','group'=>'general'],
            ['key'=>'company_address','value'=>'123 Business Avenue, Tech City','group'=>'general'],
            ['key'=>'currency','value'=>'USD','group'=>'general'],
            ['key'=>'currency_symbol','value'=>'$','group'=>'general'],
            ['key'=>'timezone','value'=>'Asia/Karachi','group'=>'general'],
            ['key'=>'date_format','value'=>'Y-m-d','group'=>'general'],
            ['key'=>'tax_rate','value'=>'10','group'=>'finance'],
            ['key'=>'mail_from_name','value'=>'CRM System','group'=>'mail'],
            ['key'=>'mail_from_address','value'=>'noreply@crm.test','group'=>'mail'],
        ];
        foreach ($settings as $s) Setting::set($s['key'],$s['value'],$s['group']);
    }
}