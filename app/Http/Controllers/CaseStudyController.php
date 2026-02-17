<?php

namespace App\Http\Controllers;

class CaseStudyController extends Controller
{
    private function cases(): array
    {
        return [
            'ceo-turnaround' => [
                'title' => 'From Burnout to Breakthrough',
                'subtitle' => 'How a tech CEO rebuilt her leadership and grew revenue 40%',
                'client' => 'Tech CEO, Series B SaaS Company',
                'industry' => 'Technology',
                'program' => 'Executive Leadership',
                'duration' => '12 months',
                'challenge' => 'Sarah came to me exhausted. She had built a successful SaaS company from zero to $8M ARR, but the demands of scaling had broken her relationship with her leadership team. She was making every decision, sleeping four hours a night, and her board was starting to question whether she could take the company to the next stage.',
                'approach' => 'We started with a full leadership assessment — 360° feedback that surfaced what Sarah suspected but hadn\'t wanted to face. Her team respected her vision but felt shut out of decisions. Over 12 months, we rebuilt her leadership operating system: delegation frameworks, communication cadences, and a new approach to strategic thinking that didn\'t require her to hold everything.',
                'results' => ['Revenue grew from $8M to $11.2M ARR (40% increase)', 'Reduced CEO work hours from 80+ to 50 per week', 'Promoted two VPs from within (previously "not ready")', 'Board confidence score improved from 3.2 to 4.7/5', 'Successfully raised Series C at 3x valuation'],
                'quote' => 'Alden didn\'t tell me what to do. He helped me see what I was doing — and why it wasn\'t working. That shift changed everything.',
            ],
            'team-transformation' => [
                'title' => 'Rebuilding a Fractured Team',
                'subtitle' => 'A healthcare leadership team went from dysfunction to cohesion',
                'client' => 'VP Operations, Regional Hospital Network',
                'industry' => 'Healthcare',
                'program' => 'Team Alignment',
                'duration' => '6 months',
                'challenge' => 'A 200-bed hospital network had just merged two facilities under one leadership team. The result was predictable: competing cultures, duplicated roles, and a leadership team that couldn\'t agree on breakfast, let alone strategy. Employee satisfaction had dropped 28 points in one quarter.',
                'approach' => 'We ran a team diagnostic that revealed the real issue: not disagreement, but avoidance. The team had never surfaced their competing assumptions about what "good care" meant. Through three intensive facilitated sessions and individual coaching, we built shared language, clarified decision rights, and created accountability structures.',
                'results' => ['Employee satisfaction recovered 35 points in 6 months', 'Reduced leadership team meeting time by 40%', 'Unified care protocols across both facilities', 'Zero voluntary leadership turnover (down from 3 departures)', 'Patient satisfaction scores reached network high'],
                'quote' => 'We went from barely tolerating each other to genuinely trusting each other. That\'s not something I thought was possible in six months.',
            ],
            'founder-exit' => [
                'title' => 'The Graceful Exit',
                'subtitle' => 'Helping a founder transition from operator to board member',
                'client' => 'Founder & CEO, E-commerce Brand',
                'industry' => 'Retail / E-commerce',
                'program' => 'Career Transition',
                'duration' => '8 months',
                'challenge' => 'After 12 years building a direct-to-consumer brand, James had accepted a PE acquisition offer. The deal required him to stay for 18 months as CEO while transitioning to a board advisor role. He was struggling with identity — who was he without the company he built?',
                'approach' => 'This was equal parts leadership coaching and identity work. We mapped the skills and values that transcended the specific company, built a narrative for his next chapter, and designed a transition plan that served both the company and James\'s personal evolution.',
                'results' => ['Smooth CEO-to-board transition completed 2 months early', 'Hired and onboarded successor CEO with 95% team retention', 'James launched advisory practice within 3 months of transition', 'Joined two nonprofit boards aligned with personal values', 'Self-reported life satisfaction: "highest in a decade"'],
                'quote' => 'I was terrified of who I\'d be without the company. Alden helped me realize I wasn\'t losing an identity — I was gaining the freedom to choose one.',
            ],
            'emerging-leader-rise' => [
                'title' => 'From Manager to VP in 18 Months',
                'subtitle' => 'An engineering director found her executive voice',
                'client' => 'Engineering Director, Fintech Startup',
                'industry' => 'Financial Technology',
                'program' => 'Emerging Leaders',
                'duration' => '6 months',
                'challenge' => 'Priya was brilliant technically but invisible strategically. She delivered exceptional work but couldn\'t translate her impact into language the executive team understood. She had been passed over for VP twice — not because of performance, but because leadership didn\'t see her as "leadership material."',
                'approach' => 'We focused on three areas: strategic communication (translating technical wins into business impact), executive presence (how she showed up in rooms with senior leaders), and political awareness (understanding the informal influence networks in her organization).',
                'results' => ['Promoted to VP of Engineering within 6 months', 'Led successful platform migration (saved $2.1M annually)', 'Named to company leadership committee', 'Now sponsors emerging leaders program internally', 'Recognized as "most improved leader" by CEO'],
                'quote' => 'I always thought the work should speak for itself. Alden taught me that the work speaks — but someone has to give it a microphone.',
            ],
        ];
    }

    public function index()
    {
        $cases = $this->cases();

        return view('cases.index', compact('cases'));
    }

    public function show(string $slug)
    {
        $cases = $this->cases();

        if (!isset($cases[$slug])) {
            abort(404);
        }

        $study = $cases[$slug];
        $study['slug'] = $slug;

        $others = collect($cases)->except($slug)->take(2)->all();

        return view('cases.show', compact('study', 'others'));
    }
}
