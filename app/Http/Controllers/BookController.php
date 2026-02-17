<?php

namespace App\Http\Controllers;

class BookController extends Controller
{
    public function index()
    {
        $chapters = [
            'Understanding Your Fertility' => 'The biology, the timeline, and what the numbers actually mean.',
            'When to Seek Help' => 'Evidence-based criteria for when to consult a specialist — not Dr. Google.',
            'Navigating the Tests' => 'Every blood test, scan, and analysis explained in plain language.',
            'IVF Demystified' => 'The complete process, step by step. What happens, what it feels like, what to expect.',
            'Alternative Paths' => 'IUI, egg freezing, donor options, surrogacy — an honest look at every route.',
            'The Emotional Journey' => 'Managing the psychological toll. When to push forward, when to pause.',
            'Choosing Your Team' => 'How to evaluate clinics, doctors, and treatment plans. The questions to ask.',
            'Your Rights as a Patient' => 'Legal frameworks, consent, data protection, and what you\'re entitled to.',
        ];

        $reviews = [
            ['text' => 'Finally, a fertility book written by someone who actually treats patients. No woo-woo, no false promises — just clear, compassionate science.', 'name' => 'Dr. Helena K.', 'role' => 'Reproductive Immunologist'],
            ['text' => 'I wish I\'d had this book two years ago. It would have saved me so much confusion and heartache.', 'name' => 'Rachel M.', 'role' => 'IVF Patient'],
            ['text' => 'The chapter on choosing your clinic should be mandatory reading. Every patient deserves this information.', 'name' => 'Prof. Nikos D.', 'role' => 'University of Athens'],
        ];

        return view('pages.book', compact('chapters', 'reviews'));
    }

    public function resources()
    {
        $resources = [
            ['title' => 'Fertility Hormone Reference Card', 'desc' => 'A printable quick-reference guide to FSH, LH, AMH, Estradiol, and Progesterone — what they mean and what\'s normal.', 'format' => 'PDF'],
            ['title' => 'Consultation Preparation Checklist', 'desc' => 'Everything to gather before your first fertility appointment. Medical records, questions to ask, and what to expect.', 'format' => 'PDF'],
            ['title' => 'IVF Cycle Tracker', 'desc' => 'A day-by-day tracker for medications, appointments, blood results, and how you\'re feeling. Print or use digitally.', 'format' => 'PDF'],
            ['title' => 'Questions to Ask Your Fertility Doctor', 'desc' => '25 evidence-based questions organised by stage: initial consultation, during treatment, and after results.', 'format' => 'PDF'],
            ['title' => 'Understanding Your Semen Analysis', 'desc' => 'A plain-language guide to reading and interpreting semen analysis results. What each parameter means.', 'format' => 'PDF'],
        ];

        return view('pages.book-resources', compact('resources'));
    }

    public function bonus()
    {
        $bonuses = [
            ['title' => 'Video: Understanding Your AMH Results', 'desc' => '15-minute video walkthrough of what AMH means, why it matters, and what different levels suggest for your treatment options.', 'type' => 'video'],
            ['title' => 'Audio: Guided Relaxation for IVF', 'desc' => 'A 20-minute guided meditation designed specifically for patients during the two-week wait. Recorded with a clinical psychologist.', 'type' => 'audio'],
            ['title' => 'Worksheet: Clinic Comparison Tool', 'desc' => 'A structured worksheet to objectively compare fertility clinics on 15 criteria that actually matter. Stop making emotional decisions.', 'type' => 'download'],
            ['title' => 'Live Q&A Access', 'desc' => 'Monthly live Q&A sessions with Dr. Sarafis. Submit your questions in advance. Recordings available for 30 days.', 'type' => 'live'],
        ];

        return view('pages.book-bonus', compact('bonuses'));
    }
}
