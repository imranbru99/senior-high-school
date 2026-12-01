<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(208) 555-4303',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@summitridgesenior.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(208) 555-4303',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'registrar@summitridgesenior.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(208) 555-4303',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Summitridge Senior High',
            'company_phone' => '(208) 555-4303',
            'company_email' => 'hello@summitridgesenior.example',
            'whatsapp' => '12085554303',
            'service_area' => 'Boise, Meridian, Eagle, Nampa & Ada County',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Senior Enrollment Fee', 'sku' => 'SMR-ENR', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Capstone Course Block', 'sku' => 'SMR-CAP', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 650, 'stock_qty' => 999],
            ['name' => 'Varsity Athletics (season)', 'sku' => 'SMR-ATH', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 195, 'stock_qty' => 999],
            ['name' => 'College Counseling Package', 'sku' => 'SMR-COL', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Final Transcript (each)', 'sku' => 'SMR-TRN', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 15, 'stock_qty' => 999],
            ['name' => 'Commencement Ticket Bundle', 'sku' => 'SMR-COMM', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 45, 'stock_qty' => 999],
            ['name' => 'Senior Gown & Stole Kit', 'sku' => 'SMR-GOWN', 'category' => 'supplies', 'unit_cost' => 55, 'unit_price' => 0, 'stock_qty' => 280],
            ['name' => 'AP Exam Late Registration', 'sku' => 'SMR-AP', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 125, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Reese Dalton', 'email' => 'reese.dalton@example.com', 'phone' => '(208) 555-4611', 'company' => null, 'city' => 'Boise', 'state' => 'ID', 'zip' => '83702', 'address' => '1200 W State St'],
            ['name' => 'Meridian Varsity Club', 'email' => 'varsity@meridianclub.example', 'phone' => '(208) 555-4620', 'company' => 'Meridian Varsity Club', 'city' => 'Meridian', 'state' => 'ID', 'zip' => '83642', 'address' => '1425 W Emerald Ave'],
            ['name' => 'Nina Okafor', 'email' => 'nina.okafor@example.com', 'phone' => '(208) 555-4599', 'company' => null, 'city' => 'Eagle', 'state' => 'ID', 'zip' => '83616', 'address' => '350 W State St'],
            ['name' => 'Ada College Bound Alliance', 'email' => 'alliance@adacollege.example', 'phone' => '(208) 555-4588', 'company' => 'Ada College Bound Alliance', 'city' => 'Boise', 'state' => 'ID', 'zip' => '83712', 'address' => '1910 W University Dr'],
            ['name' => 'Caleb Hartman', 'email' => 'caleb.h@example.com', 'phone' => '(208) 555-4577', 'company' => null, 'city' => 'Nampa', 'state' => 'ID', 'zip' => '83687', 'address' => '310 12th Ave S'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Rising senior — Dalton transfer', 'service_type' => 'admissions', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 480],
            ['customer' => 1, 'title' => 'Capstone cohort — College Alliance', 'service_type' => 'academics', 'status' => 'in_progress', 'sq_ft' => 32, 'quoted_amount' => 20800],
            ['customer' => 2, 'title' => 'Winter varsity — Meridian Club', 'service_type' => 'athletics', 'status' => 'quoted', 'sq_ft' => 18, 'quoted_amount' => 3510],
            ['customer' => 3, 'title' => 'College transcript batch — Okafor', 'service_type' => 'transcripts', 'status' => 'completed', 'sq_ft' => 6, 'quoted_amount' => 90, 'final_amount' => 90],
            ['customer' => 4, 'title' => 'Commencement tickets — Hartman', 'service_type' => 'events', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 180, 'final_amount' => 180],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Summitridge ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Senior visit — Reese Dalton'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'visit',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'College counseling — Nina Okafor'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'counseling',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Senior Transfers Deserve Credit Audits on Day One',
                'excerpt' => 'Guessing credits delays graduation.',
                'cover' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Summitridge maps transfer credits before master schedule picks land.",
            ],
            [
                'title' => 'Capstone Blocks Should Talk to College Apps',
                'excerpt' => 'Deadlines overlap in senior fall.',
                'cover' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1200&q=80',
                'body' => "Capstone ERP fields export to counseling college lists automatically.",
            ],
            [
                'title' => 'Commencement Planning Is Inventory Work',
                'excerpt' => 'Gowns and tickets are SKUs.',
                'cover' => 'https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1200&q=80',
                'body' => "Senior events track gown sizes and ticket caps beside transcript clearance flags.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Senior short on grad credits', 'body' => "Run grad audit; prioritize capstone or credit recovery; log plan with counselor and family."],
            ['category' => 'issues', 'title' => 'Athletics postseason ineligible', 'body' => "Check cumulative GPA and attendance; document appeal path on athletics record."],
            ['category' => 'guides', 'title' => 'Senior year first 30 days', 'body' => "1. Confirm grad audit.
2. Register athletics.
3. Open college counseling.
4. Order gown size.
5. Review event calendar."],
            ['category' => 'guides', 'title' => 'College apps and transcripts', 'body' => "Counseling intake.
School list.
Recommendation requests.
Transcript recipients.
Deadline tracker."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add seniors and guardians.
2. Run grad audits.
3. Schedule visits and counseling.
4. Track gowns and tickets.
5. Invoice fees.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: admissions, athletics, transcripts, senior events.
Staff: counseling logs and visit updates."],
            ['category' => 'troubleshoot', 'title' => 'Gown kit size unavailable', 'body' => "Reallocate from hold stock; notify family; update commencement roster."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }
    }
}
