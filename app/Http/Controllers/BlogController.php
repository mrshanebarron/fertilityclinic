<?php

namespace App\Http\Controllers;

class BlogController extends Controller
{
    private function allPosts()
    {
        return [
            ['slug' => 'understanding-amh', 'title' => 'Understanding Your AMH: What the Numbers Really Mean', 'excerpt' => 'AMH is one of the most misunderstood fertility markers. Here\'s what it tells you — and what it doesn\'t.', 'category' => 'Fertility Science', 'date' => 'Feb 8, 2026', 'read' => '6 min', 'body' => 'Anti-Müllerian Hormone (AMH) has become one of the first tests ordered in any fertility investigation. It\'s useful — but it\'s widely misinterpreted. AMH reflects your ovarian reserve: the quantity of eggs remaining. It does NOT tell you about egg quality, your chance of conceiving naturally, or whether IVF will work. A low AMH in a 32-year-old means something very different from a low AMH in a 42-year-old. Context matters enormously, and a single number should never determine your treatment path.'],
            ['slug' => 'ivf-greece-guide', 'title' => 'Your Complete Guide to IVF in Greece: What International Patients Need to Know', 'excerpt' => 'Everything from legal frameworks to logistics. A practical guide for patients considering fertility treatment in Greece.', 'category' => 'IVF Abroad', 'date' => 'Jan 20, 2026', 'read' => '8 min', 'body' => 'Greece has quietly become one of Europe\'s most popular destinations for fertility treatment. The reasons are straightforward: high clinical standards at lower costs, progressive legislation, short waiting times, and English-speaking medical teams. But planning IVF abroad involves practical considerations that many patients don\'t think about until they\'re already committed. This guide covers everything: the legal framework, what to expect at the clinic, logistics of travel and accommodation, and how to prepare medically before you arrive.'],
            ['slug' => 'fertility-after-35', 'title' => 'Fertility After 35: Separating Science from Scaremongering', 'excerpt' => 'The "fertility cliff" narrative is more complex than headlines suggest. Here\'s what the research actually shows.', 'category' => 'Fertility Science', 'date' => 'Dec 15, 2025', 'read' => '7 min', 'body' => 'The media loves a dramatic fertility narrative: your eggs have an expiry date, and it\'s 35. The reality is more nuanced. Yes, fertility declines with age — that\'s biology. But the decline is gradual, not a cliff. The landmark study most headlines cite was based on French birth records from the 1700s. Modern medicine tells a different story. At 35, the average monthly chance of conception is about 15-20%. At 40, it\'s closer to 5-10%. These are averages — individual variation is enormous. The most important factor isn\'t your age alone, but your specific ovarian reserve and overall health.'],
            ['slug' => 'emotional-toll-ivf', 'title' => 'The Emotional Toll of IVF: What Nobody Talks About', 'excerpt' => 'Infertility treatment affects your mental health as much as your body. Acknowledging this is the first step.', 'category' => 'Wellbeing', 'date' => 'Nov 28, 2025', 'read' => '5 min', 'body' => 'We talk a lot about IVF protocols, success rates, and medication side effects. We don\'t talk enough about the psychological impact. The constant waiting. The hope-disappointment cycle. The strain on relationships. The financial pressure. The isolation of a journey that most of your friends don\'t understand. In my practice, I see this every day. The patients who cope best aren\'t the ones who ignore their emotions — they\'re the ones who acknowledge them and build support systems around the process.'],
        ];
    }

    public function index()
    {
        $posts = $this->allPosts();
        return view('blog.index', compact('posts'));
    }

    public function show($slug)
    {
        $posts = $this->allPosts();
        $post = collect($posts)->firstWhere('slug', $slug) ?? $posts[0];
        $related = collect($posts)->where('slug', '!=', $post['slug'])->take(2)->values()->all();
        return view('blog.show', compact('post', 'related'));
    }
}
