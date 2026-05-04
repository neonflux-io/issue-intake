<?php

namespace Database\Seeders;

use App\Models\Issue;
use App\Services\IssueSummaryService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class IssueSeeder extends Seeder
{
    public function run(): void
    {
        $summaryService = app(IssueSummaryService::class);

        $rows = [
            [
                'title' => 'Users cannot login after password policy rollout',
                'description' => 'Helpdesk reports a spike in tickets: users see “invalid password” when signing in through SSO, and some VPN access attempts fail with access denied even after a known-good password reset. Need correlation with the policy change window.',
                'priority' => 'medium',
                'category' => 'Access',
                'status' => 'open',
                'due_at' => Carbon::now()->addDays(4),
            ],
            [
                'title' => 'Duplicate charge on invoice for enterprise account',
                'description' => 'Customer finance forwarded the April invoice: two identical payment lines posted for the same billing period. They request a billing review and refund of the duplicate payment before month-end close.',
                'priority' => 'high',
                'category' => 'Billing',
                'status' => 'open',
                'due_at' => Carbon::now()->addWeek(),
            ],
            [
                'title' => 'Checkout API returning HTTP 500 under load',
                'description' => 'Since yesterday evening the payment API intermittently returns HTTP 500 with a generic error payload. Server metrics show CPU saturation on the API tier during peak traffic. SRE is capturing stack traces from the error handler.',
                'priority' => 'medium',
                'category' => 'Platform',
                'status' => 'in_progress',
                'due_at' => Carbon::now()->addDays(2),
            ],
            [
                'title' => 'Question: headset compatibility list for softphone rollout',
                'description' => 'A site lead asked whether any USB-C headset models are officially unsupported for the upcoming softphone rollout. Low urgency; no outage or access impact. Prefer a short FAQ pointer if we already documented this.',
                'priority' => 'low',
                'category' => 'General',
                'status' => 'open',
                'due_at' => Carbon::now()->addMonth(),
            ],
            // 5. Urgent production issue
            [
                'title' => 'URGENT: production order service degraded',
                'description' => 'Production order submission is failing across regions after the last deploy. Monitoring shows elevated error rates on the primary cluster; incident bridge is live. Urgent rollback or hotfix decision needed from engineering leadership.',
                'priority' => 'urgent',
                'category' => 'Production',
                'status' => 'open',
                'due_at' => Carbon::now()->addHours(6),
            ],
            [
                'title' => 'Printer driver conflicts on finance laptops — resolved',
                'description' => 'Finance laptops were blue-screening after the universal print driver update. We rolled back the driver package, validated printing on ten pilot machines, and confirmed with the requester. Ticket can be closed as resolved.',
                'priority' => 'medium',
                'category' => 'Hardware',
                'status' => 'resolved',
                'due_at' => Carbon::now()->subDays(2),
            ],
            [
                'title' => 'HR system data migration — in progress',
                'description' => 'We are migrating employee cost centers into the new HRIS as part of the Q2 reorganisation. Validation scripts are running in batches; business owners are reviewing exceptions daily. No customer-facing outage expected during this phase.',
                'priority' => 'medium',
                'category' => 'HR Systems',
                'status' => 'in_progress',
                'due_at' => Carbon::now()->addDays(10),
            ],
            [
                'title' => 'Vendor access attestation still unsigned',
                'description' => 'Security operations opened this ticket because the vendor access attestation for the analytics integration was due last week and remains unsigned. Owner reassignment is needed to unblock the review queue.',
                'priority' => 'medium',
                'category' => 'Compliance',
                'status' => 'open',
                'due_at' => Carbon::now()->subDays(6),
            ],
        ];

        foreach ($rows as $data) {
            $issue = Issue::create($data);
            $summaryService->syncForIssue($issue);
        }
    }
}
