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
                'phone' => '(312) 555-6803',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@boardroomcorporate.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-6803',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'registrar@boardroomcorporate.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-6803',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Boardroom Corporate Training',
            'company_phone' => '(312) 555-6803',
            'company_email' => 'hello@boardroomcorporate.example',
            'whatsapp' => '13125556803',
            'service_area' => 'Chicago, Evanston, Oak Park, Naperville & Chicagoland',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Full Program Tuition', 'sku' => 'BRD-PG-TU', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 9850, 'stock_qty' => 999],
            ['name' => 'Admissions Application Fee', 'sku' => 'BRD-ADM', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Skills Advising Block', 'sku' => 'BRD-ADV', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Lab Access Pack (month)', 'sku' => 'BRD-LAB', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'Learner Services Pack', 'sku' => 'BRD-SS-WL', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Continuing Ed Certificate Cohort', 'sku' => 'BRD-CE-CERT', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 680, 'stock_qty' => 999],
            ['name' => 'Course Materials Kit', 'sku' => 'BRD-KIT', 'category' => 'supplies', 'unit_cost' => 80, 'unit_price' => 0, 'stock_qty' => 48],
            ['name' => 'Certificate Reprint', 'sku' => 'BRD-CERT', 'category' => 'supplies', 'unit_cost' => 120, 'unit_price' => 0, 'stock_qty' => 15],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Morgan Ellis', 'email' => 'morgan.ellis@example.com', 'phone' => '(312)55-4911', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '00001', 'address' => '100 College Row'],
            ['name' => 'Boardroom Alumni Council', 'email' => 'alumni@boardroomcorporate.example', 'phone' => '(312)55-4921', 'company' => 'Boardroom Alumni Council', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '00002', 'address' => '200 Campus Plaza'],
            ['name' => 'Riley Santos', 'email' => 'riley.santos@example.com', 'phone' => '(312)55-4931', 'company' => null, 'city' => 'Nearby', 'state' => 'IL', 'zip' => '00003', 'address' => '44 Scholar Lane'],
            ['name' => 'Regional Employer Partners', 'email' => 'partners@regionalcohort.example', 'phone' => '(312)55-4941', 'company' => 'Regional Employer Partners', 'city' => 'Metro', 'state' => 'IL', 'zip' => '00004', 'address' => '90 Innovation Way'],
            ['name' => 'Workforce Development Board', 'email' => 'workforce@metroboard.example', 'phone' => '(312)55-4951', 'company' => 'Workforce Development Board', 'city' => 'County', 'state' => 'IL', 'zip' => '00005', 'address' => '500 Community Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Admissions packet — Ellis', 'service_type' => 'admissions', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 75],
            ['customer' => 1, 'title' => 'Career track advising — Alumni Council', 'service_type' => 'undergraduate', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 6220],
            ['customer' => 2, 'title' => 'Specialty intake — Santos', 'service_type' => 'facilitator', 'status' => 'quoted', 'sq_ft' => 3, 'quoted_amount' => 4650],
            ['customer' => 3, 'title' => 'Lab access — Employer Partners', 'service_type' => 'housing', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 450, 'final_amount' => 450],
            ['customer' => 4, 'title' => 'Continuing ed cohort — Workforce Board', 'service_type' => 'continuing', 'status' => 'invoiced', 'sq_ft' => 28, 'quoted_amount' => 11840, 'final_amount' => 11840],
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
                    'notes' => 'Seeded demo job for Boardroom ERP.',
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
            ['title' => 'Admissions consult — Morgan Ellis'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'admissions',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Learner services — Riley Santos'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'facilitator',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Corporate Training Center Admissions Checklists Beat Inbox Chaos',
                'excerpt' => 'Orientations need one source of truth.',
                'cover' => 'https://images.unsplash.com/photo-1521737710464-8b9f486343f4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Boardroom publishes document queues on the learner portal before intake meetings.",
            ],
            [
                'title' => 'Skills Audits Should Match Instructor Notes',
                'excerpt' => 'Registrars and instructors must read the same map.',
                'cover' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP program pages sync skill milestones advisers and completion desks both trust.",
            ],
            [
                'title' => 'Placement Holds Belong on the Learner Timeline',
                'excerpt' => 'Learners deserve one status screen.',
                'cover' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Placement notes and registration holds merge on a single ERP learner dashboard.",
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
            ['category' => 'issues', 'title' => 'Learner missing transcript in admissions queue', 'body' => "1. Request official PDF.
2. Log receipt date.
3. Notify adviser.
4. Update portal checklist."],
            ['category' => 'issues', 'title' => 'Lab access conflicts with course overload', 'body' => "Escalate to registrar; adjust hold flags; confirm lab seat before cohort deadline."],
            ['category' => 'guides', 'title' => 'First month after corporate training center admissions offer', 'body' => "1. Pay deposit.
2. Complete skills survey.
3. Meet adviser.
4. Register cohort.
5. Activate lab access."],
            ['category' => 'guides', 'title' => 'From continuing ed to career-track status', 'body' => "Finish certificate cohort.
Apply via admissions.
Transfer ERP profile.
Meet registrar."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add learners and programs.
2. Create admissions and cohort jobs.
3. Schedule appointments.
4. Track materials and lab access.
5. Invoice tuition.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: admissions, programs, invoices, labs.
Staff: learner services and appointment updates."],
            ['category' => 'issues', 'title' => 'Cohort job out of sync with registrar', 'body' => "Reconcile enrollment term; update cohort job; notify sponsored employers."],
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
