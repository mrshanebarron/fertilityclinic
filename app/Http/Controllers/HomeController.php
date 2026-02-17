<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $services = [
            ['icon' => 'consultation', 'title' => 'Online Fertility Consultations', 'desc' => 'Expert guidance from a board-certified reproductive specialist — from anywhere in the world. Video consultations in English and Greek.', 'link' => 'consultations'],
            ['icon' => 'ivf', 'title' => 'IVF Treatment in Greece', 'desc' => 'World-class fertility treatment at a fraction of the cost. Personalised protocols, transparent pricing, and comprehensive support throughout your journey.', 'link' => 'ivf'],
            ['icon' => 'book', 'title' => 'The Fertility Navigator', 'desc' => 'Evidence-based guidance for your fertility journey. Written by Dr. Sarafis to help you understand your options and make informed decisions.', 'link' => 'book'],
        ];

        $stats = [
            'Years Experience' => '18+',
            'IVF Cycles Supervised' => '3,200+',
            'Countries Served' => '24',
            'Patient Satisfaction' => '97%',
        ];

        $testimonials = [
            ['text' => 'Dr. Sarafis gave us hope when we had almost given up. His calm, evidence-based approach made all the difference. We now have our beautiful daughter.', 'name' => 'Sarah & James', 'from' => 'London, UK'],
            ['text' => 'The online consultation saved us months of uncertainty. Clear, honest, and thorough. We knew exactly what to expect before flying to Greece.', 'name' => 'Emma T.', 'from' => 'Melbourne, Australia'],
            ['text' => 'What struck me most was how much time he spent explaining everything. No rush, no upselling. Just genuine, expert care.', 'name' => 'Maria & Andreas', 'from' => 'Munich, Germany'],
        ];

        return view('pages.home', compact('services', 'stats', 'testimonials'));
    }

    public function consultations()
    {
        $packages = [
            ['name' => 'Initial Consultation', 'price' => '250', 'duration' => '45 min', 'desc' => 'Comprehensive review of your fertility history, test results, and treatment options. Includes personalised recommendations and written summary.', 'includes' => ['Medical history review', 'Test result analysis', 'Treatment plan discussion', 'Written summary within 48h', 'Follow-up email support (7 days)']],
            ['name' => 'Follow-Up Consultation', 'price' => '150', 'duration' => '30 min', 'desc' => 'Progress review for existing patients. Discuss test results, adjust treatment plans, or get a second opinion on recommended protocols.', 'includes' => ['Progress assessment', 'Treatment plan adjustment', 'New test interpretation', 'Updated written summary']],
            ['name' => 'Second Opinion Package', 'price' => '350', 'duration' => '60 min', 'desc' => 'Comprehensive review of your complete fertility file including previous treatment records. Detailed analysis with alternative recommendations.', 'includes' => ['Full file review (pre-call)', 'Extended consultation', 'Comparative analysis', 'Detailed written report', '14-day follow-up support']],
        ];

        $process = [
            'Book Online' => 'Choose your consultation type and select a time that works for your timezone. Secure payment via Stripe.',
            'Submit Records' => 'Upload your medical records, test results, and any previous treatment summaries before your appointment.',
            'Video Consultation' => 'Meet Dr. Sarafis via secure video call. Discuss your history, ask questions, and explore your options.',
            'Receive Your Plan' => 'Within 48 hours, receive a detailed written summary with personalised recommendations and next steps.',
        ];

        return view('pages.consultations', compact('packages', 'process'));
    }

    public function ivf()
    {
        $advantages = [
            ['title' => 'Transparent Pricing', 'desc' => 'Complete IVF cycle from €3,800. No hidden fees, no surprise add-ons. You know exactly what you\'ll pay before you arrive.'],
            ['title' => 'English-Speaking Team', 'desc' => 'Every member of the clinical team speaks fluent English. From your first call to your final scan, communication is never a barrier.'],
            ['title' => 'Short Waiting Times', 'desc' => 'Begin treatment within 4-6 weeks of your consultation. No 12-month NHS queues. No lengthy private clinic waitlists.'],
            ['title' => 'European Standards', 'desc' => 'Greek fertility clinics operate under strict EU medical regulations. Equipment, protocols, and lab standards match any Western European centre.'],
            ['title' => 'Favourable Legal Framework', 'desc' => 'Greece has one of Europe\'s most progressive reproductive medicine laws. Egg donation, sperm donation, and embryo donation are fully legal and regulated.'],
            ['title' => 'Mediterranean Recovery', 'desc' => 'Recover in a beautiful, warm environment. Many patients combine treatment with a short break in Thessaly or the Greek islands.'],
        ];

        $pricing = [
            ['treatment' => 'Standard IVF Cycle', 'price' => '3,800', 'includes' => 'Monitoring, egg retrieval, embryo transfer, medications'],
            ['treatment' => 'IVF with ICSI', 'price' => '4,200', 'includes' => 'Standard IVF + intracytoplasmic sperm injection'],
            ['treatment' => 'IVF with Egg Donation', 'price' => '5,500', 'includes' => 'Donor selection, synchronisation, full IVF cycle'],
            ['treatment' => 'Frozen Embryo Transfer', 'price' => '1,200', 'includes' => 'Preparation, thawing, transfer, monitoring'],
            ['treatment' => 'Fertility Assessment', 'price' => '450', 'includes' => 'Hormonal panel, ultrasound, sperm analysis, consultation'],
        ];

        return view('pages.ivf', compact('advantages', 'pricing'));
    }

    public function about()
    {
        $credentials = [
            'MD — University of Thessaly, Faculty of Medicine',
            'PhD — Reproductive Endocrinology & Infertility',
            'Fellowship — Assisted Reproduction, University Hospital of Larisa',
            'Member — European Society of Human Reproduction and Embryology (ESHRE)',
            'Member — American Society for Reproductive Medicine (ASRM)',
            'Published — 30+ peer-reviewed papers on IVF outcomes and protocols',
        ];

        $milestones = [
            '2008' => 'Completed medical degree with distinction, University of Thessaly',
            '2012' => 'PhD awarded in Reproductive Endocrinology',
            '2014' => 'Appointed Senior Fertility Consultant, University Hospital of Larisa',
            '2018' => 'Published landmark study on individualised ovarian stimulation',
            '2022' => 'Launched international online consultation practice',
            '2025' => 'Published "The Fertility Navigator" — evidence-based patient guide',
        ];

        return view('pages.about', compact('credentials', 'milestones'));
    }

    public function faq()
    {
        $faqs = [
            ['q' => 'How do online fertility consultations work?', 'a' => 'After booking and paying online, you\'ll receive a secure video link. Before your appointment, you upload any relevant medical records. During the call, Dr. Sarafis will review your history, discuss your options, and answer all your questions. Within 48 hours, you\'ll receive a detailed written summary with recommendations.'],
            ['q' => 'Do I need a referral to book a consultation?', 'a' => 'No referral is needed. You can book directly through our website. If you have existing test results or medical records, we encourage you to upload them before your appointment — but it\'s not required for an initial consultation.'],
            ['q' => 'What languages does Dr. Sarafis speak?', 'a' => 'Dr. Sarafis is fluent in English and Greek. All consultations, reports, and follow-up communications are available in both languages.'],
            ['q' => 'How much does IVF cost in Greece compared to the UK or USA?', 'a' => 'A standard IVF cycle in Greece costs €3,800-4,200, compared to £5,000-8,000 in the UK or $15,000-25,000 in the USA. Greek clinics maintain the same EU medical standards at significantly lower costs.'],
            ['q' => 'Is egg donation legal in Greece?', 'a' => 'Yes. Greece has one of Europe\'s most progressive legal frameworks for reproductive medicine. Egg donation, sperm donation, and embryo donation are fully legal and regulated. Donor anonymity is protected by law.'],
            ['q' => 'How long would I need to stay in Greece for IVF treatment?', 'a' => 'Most patients stay for 10-14 days, depending on their protocol. Some protocols require only 5-7 days in Greece, with monitoring done locally before arrival. Dr. Sarafis will advise on the optimal timeline during your consultation.'],
            ['q' => 'Can I use my consultation to get a second opinion?', 'a' => 'Absolutely. Our Second Opinion Package is specifically designed for patients who want an independent review of their fertility file and treatment recommendations from another specialist.'],
            ['q' => 'What happens after I book a consultation?', 'a' => 'You\'ll receive a confirmation email with your appointment details, a secure upload link for medical records, and pre-consultation questionnaire. The video call link is sent 24 hours before your appointment.'],
        ];

        return view('pages.faq', compact('faqs'));
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function privacy()
    {
        return view('pages.privacy');
    }
}
