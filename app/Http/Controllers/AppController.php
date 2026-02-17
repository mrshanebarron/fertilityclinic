<?php

namespace App\Http\Controllers;

class AppController extends Controller
{
    public function index()
    {
        $features = [
            ['title' => 'Cycle Tracking', 'desc' => 'Track your menstrual cycle, ovulation, and fertile windows with clinical-grade accuracy. Sync with wearables for temperature data.'],
            ['title' => 'Medication Reminders', 'desc' => 'Never miss a dose. Customisable reminders for every medication in your protocol, with dosage and timing notes.'],
            ['title' => 'Symptom Diary', 'desc' => 'Log physical and emotional symptoms daily. Share reports directly with your doctor for better-informed consultations.'],
            ['title' => 'Lab Results Tracker', 'desc' => 'Store and visualise your hormone levels, ultrasound results, and semen analyses over time. See trends, not just numbers.'],
            ['title' => 'Educational Content', 'desc' => 'Evidence-based articles and videos curated by Dr. Sarafis. Updated monthly with the latest research findings.'],
            ['title' => 'Community Support', 'desc' => 'Moderated peer support forum. Connect with others on similar journeys. Anonymous participation available.'],
        ];

        return view('pages.app', compact('features'));
    }

    public function premium()
    {
        $premiumFeatures = [
            ['title' => 'AI Protocol Companion', 'desc' => 'Upload your treatment protocol and get a personalised timeline with daily guidance, medication reminders, and preparation tips.'],
            ['title' => 'Doctor Messaging', 'desc' => 'Direct secure messaging with Dr. Sarafis\' clinical team. 24-hour response time guaranteed. For existing patients only.'],
            ['title' => 'Advanced Analytics', 'desc' => 'Deep analysis of your cycle data with pattern recognition. Exportable reports for your fertility specialist.'],
            ['title' => 'Exclusive Webinars', 'desc' => 'Monthly live sessions on specific fertility topics. IVF preparation, nutrition, mental health, and more.'],
        ];

        return view('pages.app-premium', compact('premiumFeatures'));
    }
}
