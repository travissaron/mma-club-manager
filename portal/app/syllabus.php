<?php
/**
 * MMA Gym Manager — English-First Curriculum & Fight Camp Syllabus
 * Sovereign standalone curriculum covering Level 1–5 progression:
 * Striking & Defense, Wrestling & Takedowns, Cage Clinch, and Ground & Submissions.
 */
declare(strict_types=1);

/** Core MMA Pillars */
function judo_mottos(): array {
    return [
        'seiryoku' => [
            'kanji' => 'Range',
            'romaji' => 'Seamless Transitions',
            'english' => 'Connect Striking, Wrestling & Grappling',
            'meaning' => 'MMA is not separate arts bolted together—every strike sets up the clinch or shot, and every takedown sets up ground control.',
            'author' => 'MMA Curriculum Principle',
        ],
        'jita' => [
            'kanji' => 'Cage Craft',
            'romaji' => 'Control Space & Position',
            'english' => 'Ring Generalship, Wall-Walking & Top Pressure',
            'meaning' => 'Use footwork, underhooks, and cage positioning to dictate where the fight takes place.',
            'author' => 'MMA Curriculum Principle',
        ],
        'fukuda' => [
            'kanji' => 'Safety',
            'romaji' => 'Smart Sparring & Longevity',
            'english' => 'Train Hard, Spar Controlled, Protect Your Team',
            'meaning' => 'High-IQ technical sparring and proper protective gear keep athletes healthy and fight-ready.',
            'author' => 'MMA Gym Standard',
        ],
    ];
}

/** Complete MMA Level Progression (English-first) */
function grades(): array {
    static $grades = null;
    if ($grades) return $grades;

    $grades = [
        'foundations' => [
            'slug' => 'foundations',
            'level' => 0,
            'name' => 'Level 1 — Foundations',
            'japanese' => 'Level 1 · Introductory',
            'belt' => 'Level 1 (Foundations)',
            'belt_color' => '#E8EEEC',
            'belt_text' => '#0D1E1C',
            'min_time' => 'Introductory (0–3 months)',
            'points_required' => 0,
            'equivalency' => 'Entry level — Stance, basic boxing, sprawls, and safe mat movement',
            'purpose' => 'MMA stance, basic punches/kicks, sprawl defense, and foundational ground survival.',
            'intro' => 'Level 1 builds safe striking mechanics, level-change awareness, and basic escapes.',
            'sections' => [
                'striking' => [
                    'title' => 'Striking & Defense Fundamentals',
                    'intro' => 'Balanced stance and clean basic strikes.',
                    'items' => [
                        'm1_01' => ['label' => 'MMA Stance, Footwork & High Guard', 'sub' => 'Wider base for takedown defense while keeping hands protecting the chin.'],
                        'm1_02' => ['label' => 'Jab, Cross, Lead Hook & Low Calf/Thigh Kick', 'sub' => 'Hip rotation, chin tucked, returning hands to guard.'],
                        'm1_03' => ['label' => 'Slip, Roll, Parry & Check Low Kick', 'sub' => 'Defensive head movement and shin-checking fundamentals.'],
                    ],
                ],
                'grappling' => [
                    'title' => 'Wrestling & Ground Survival',
                    'intro' => 'Staying upright or getting back to your feet.',
                    'items' => [
                        'm1_04' => ['label' => 'Stance, Level Change & Sprawl Defense', 'sub' => 'Hips back, heavy chest on opponent\'s shoulders, crossface.'],
                        'm1_05' => ['label' => 'Hip Escape, Technical Stand-Up & Closed Guard Posture', 'sub' => 'Protecting against strikes from bottom and standing safely.'],
                    ],
                ],
            ],
        ],

        'fundamentals' => [
            'slug' => 'fundamentals',
            'level' => 1,
            'name' => 'Level 2 — Fundamentals',
            'japanese' => 'Level 2 · Core MMA',
            'belt' => 'Level 2 (Fundamentals)',
            'belt_color' => '#2563EB',
            'belt_text' => '#FFFFFF',
            'min_time' => '3–6 months',
            'points_required' => 0,
            'equivalency' => 'Core MMA — Punch-to-takedown chains, cage get-ups & basic submissions',
            'purpose' => 'Connecting boxing/kickboxing combinations to double/single legs and cage-wall wrestling.',
            'intro' => 'Level 2 bridges the gap between striking and wrestling.',
            'sections' => [
                'transitions' => [
                    'title' => 'Striking-to-Wrestling & Cage Clinch',
                    'intro' => 'Blending levels smoothly.',
                    'items' => [
                        'm2_01' => ['label' => 'Jab-Cross → Reactive Double Leg Takedown', 'sub' => 'Using high hands to force a guard reaction before shooting.'],
                        'm2_02' => ['label' => 'Cage Wall-Walk Get-Up & Underhook Pummeling', 'sub' => 'Clearing hips off the fence and winning inside position.'],
                        'm2_03' => ['label' => 'Thai Clinch Knees & Clinch Breaks', 'sub' => 'Posture control and safe disengagement.'],
                    ],
                ],
                'ground' => [
                    'title' => 'Top Control & Core Submissions',
                    'intro' => 'Control and high-percentage finishes.',
                    'items' => [
                        'm2_04' => ['label' => 'Half Guard & Side Control Pinning (Wrist Ride)', 'sub' => 'Controlling opponent\'s posting hands on the mat.'],
                        'm2_05' => ['label' => 'Rear Naked Choke, Arm-Triangle & Guillotine', 'sub' => 'Clean finishing mechanics with MMA gloves on.'],
                    ],
                ],
            ],
        ],

        'intermediate' => [
            'slug' => 'intermediate',
            'level' => 2,
            'name' => 'Level 3 — Intermediate',
            'japanese' => 'Level 3 · Technical',
            'belt' => 'Level 3 (Intermediate)',
            'belt_color' => '#7C3AED',
            'belt_text' => '#FFFFFF',
            'min_time' => '6–12 months',
            'points_required' => 0,
            'equivalency' => 'Intermediate — Cage wrestling, ground-and-pound posture & counter-striking',
            'purpose' => 'Tactical sparring, cage-pinning offense, and counter-wrestling.',
            'intro' => 'Level 3 introduces live cage transitions, angles, and multi-phase sparring.',
            'sections' => [
                'cage' => [
                    'title' => 'Cage Offense, Defense & Ground Control',
                    'intro' => 'Controlling the fence and mat.',
                    'items' => [
                        'm3_01' => ['label' => 'Body-Lock & Single-Leg Finishes Against the Cage', 'sub' => 'Running the pipe, trip variations, and mat returns.'],
                        'm3_02' => ['label' => 'Ground-and-Pound Posture & Passing Transitions', 'sub' => 'Creating space to strike safely while advancing to mount/back.'],
                        'm3_03' => ['label' => 'Controlled 3-Minute MMA Sparring Rounds', 'sub' => 'Composure, cardio pacing, and seamless range changes.'],
                    ],
                ],
            ],
        ],

        'advanced' => [
            'slug' => 'advanced',
            'level' => 3,
            'name' => 'Level 4 — Advanced',
            'japanese' => 'Level 4 · Competitive',
            'belt' => 'Level 4 (Advanced)',
            'belt_color' => '#784826',
            'belt_text' => '#FFFFFF',
            'min_time' => '12+ months',
            'points_required' => 0,
            'equivalency' => 'Advanced — Amateur/Interclub Fight Readiness',
            'purpose' => 'Southpaw/orthodox tactical adjustments, scramble chains, and camp conditioning.',
            'intro' => 'Level 4 prepares athletes for amateur competition and high-level sparring.',
            'sections' => [
                'tactics' => [
                    'title' => 'Tactical Systems & Fight IQ',
                    'intro' => 'Adapting mid-round.',
                    'items' => [
                        'm4_01' => ['label' => 'Open-Stance Footwork & Lead-Hand Battle', 'sub' => 'Winning outside foot position and countering rear kicks/shots.'],
                        'm4_02' => ['label' => 'Front Headlock & Scramble Chains (D\'Arce / Go-Behind)', 'sub' => 'Punishing failed takedowns immediately.'],
                    ],
                ],
            ],
        ],

        '1st-dan' => [
            'slug' => '1st-dan',
            'level' => 4,
            'name' => 'Level 5 — Fight Team / Coach',
            'japanese' => 'Level 5 · Pro-Am & Coaching',
            'belt' => 'Level 5 (Fight Team)',
            'belt_color' => '#14171A',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Competition / Coaching Track',
            'points_required' => 0,
            'equivalency' => 'Fight Team & Coaching Standard',
            'purpose' => 'Full camp preparation, game-planning, cornering, and coaching fundamentals.',
            'intro' => 'Level 5 represents complete MMA fluency, camp discipline, and team leadership.',
            'sections' => [
                'team' => [
                    'title' => 'Fight Camp, Cornering & Coaching',
                    'intro' => 'Complete athlete & coach stewardship.',
                    'items' => [
                        'm5_01' => ['label' => 'Structured 6–8 Week Fight Camp & Weight-Management Log', 'sub' => 'Peaking conditioning, taper, and medical compliance.'],
                        'm5_02' => ['label' => 'Cornering, Pad-Holding & Sparring Supervision', 'sub' => 'Clear round-break feedback and keeping training partners safe.'],
                    ],
                ],
            ],
        ],
    ];

    return $grades;
}

function all_belt_ranks(): array {
    return [
        'white' => 'Level 1 — Foundations',
        'fundamentals' => 'Level 2 — Fundamentals',
        'intermediate' => 'Level 3 — Intermediate',
        'advanced' => 'Level 4 — Advanced',
        '1st-dan' => 'Level 5 — Fight Team / Coach',
    ];
}

function grade_get(string $slug): ?array {
    if ($slug === 'white') $slug = 'foundations';
    if (preg_match('/^(?:[2-9]|10)th-dan$|^(?:2nd|3rd)-dan$/', $slug)) $slug = '1st-dan';
    return grades()[$slug] ?? null;
}

function user_grade_context(string $beltRank): array {
    $all = array_keys(grades());
    if ($beltRank === 'white') {
        $currentSlug = 'foundations';
    } elseif (preg_match('/^(?:[2-9]|10)th-dan$|^(?:2nd|3rd)-dan$/', $beltRank)) {
        $currentSlug = '1st-dan';
    } elseif (isset(grades()[$beltRank])) {
        $currentSlug = $beltRank;
    } else {
        $currentSlug = 'foundations';
    }
    $idx = array_search($currentSlug, $all, true);
    if ($idx === false) $idx = 0;
    $nextSlug = ($idx < count($all) - 1) ? $all[$idx + 1] : $currentSlug;
    $prevSlug = ($idx > 0) ? $all[$idx - 1] : null;
    return [
        'current_slug' => $currentSlug,
        'current_grade' => grade_get($currentSlug),
        'next_slug' => $nextSlug,
        'next_grade' => grade_get($nextSlug),
        'prev_slug' => $prevSlug,
        'prev_grade' => $prevSlug ? grade_get($prevSlug) : null,
    ];
}

function gokyo_no_waza(): array {
    return [];
}

function katame_waza_library(): array {
    return [];
}

function documents(): array {
    return [
        [
            'slug' => 'mma-curriculum',
            'title' => 'MMA Gym Curriculum & Level Progression Guide',
            'category' => 'Syllabus',
            'filename' => 'Dojo-Grading-Syllabus.pdf',
            'description' => 'Level 1–5 skill benchmarks across striking, wrestling, clinch, and ground.',
        ],
        [
            'slug' => 'code-of-conduct',
            'title' => 'Sparring Safety, Gear & Gym Code of Conduct',
            'category' => 'Gym Policy',
            'filename' => 'Dojo-Code-of-Conduct.pdf',
            'description' => 'Required protective gear (16oz sparring gloves, 7oz MMA gloves, shin guards, mouthguard) and gym etiquette.',
        ],
    ];
}

function judo_terminology(): array {
    return [
        ['jp' => 'Unified', 'rom' => 'Unified Rules', 'en' => 'Standard 10-Point Must MMA scoring & foul framework'],
        ['jp' => 'Sprawl', 'rom' => 'Takedown Defense', 'en' => 'Dropping hips back and heavy chest to stop a shot'],
        ['jp' => 'Underhook', 'rom' => 'Clinch Control', 'en' => 'Arm threaded under opponent\'s armpit for leverage'],
        ['jp' => 'Whizzer', 'rom' => 'Overhook', 'en' => 'Arm wrapped over opponent\'s shoulder to block a takedown/back take'],
        ['jp' => 'Wall-Walk', 'rom' => 'Cage Get-Up', 'en' => 'Using the fence to post and stand back up safely'],
        ['jp' => 'GnP', 'rom' => 'Ground and Pound', 'en' => 'Striking from a dominant top grappling position'],
        ['jp' => 'RNC', 'rom' => 'Rear Naked Choke', 'en' => 'Strangle from back control without needing a gi'],
        ['jp' => 'TKO', 'rom' => 'Technical Knockout', 'en' => 'Referee stoppage due to unanswered strikes or injury'],
        ['jp' => 'Split', 'rom' => 'Split / Unanimous', 'en' => 'Judges\' scorecard outcomes after all scheduled rounds'],
    ];
}

function grade_total_items(string $slug): int {
    $g = grade_get($slug);
    if (!$g) return 0;
    $count = 0;
    foreach ($g['sections'] as $sec) {
        $count += count($sec['items']);
    }
    return $count;
}

function grade_progress_stats(int $userId, string $slug): array {
    $g = grade_get($slug);
    if (!$g) return ['done' => 0, 'failed' => 0, 'total' => 0, 'pct' => 0];
    $userProgress = user_progress_all($userId);
    $total = 0;
    $done = 0;
    $failed = 0;
    foreach ($g['sections'] as $sec) {
        foreach ($sec['items'] as $key => $item) {
            $total++;
            if (isset($userProgress[$key])) {
                if (($userProgress[$key]['status'] ?? 'passed') === 'failed') {
                    $failed++;
                } else {
                    $done++;
                }
            }
        }
    }
    $pct = $total > 0 ? (int)round(($done / $total) * 100) : 0;
    return ['done' => $done, 'failed' => $failed, 'total' => $total, 'pct' => $pct];
}

function overall_progress_stats(int $userId): array {
    $userProgress = user_progress_all($userId);
    $total = 0;
    $done = 0;
    $failed = 0;
    foreach (grades() as $g) {
        foreach ($g['sections'] as $sec) {
            foreach ($sec['items'] as $key => $item) {
                $total++;
                if (isset($userProgress[$key])) {
                    if (($userProgress[$key]['status'] ?? 'passed') === 'failed') {
                        $failed++;
                    } else {
                        $done++;
                    }
                }
            }
        }
    }
    $pct = $total > 0 ? (int)round(($done / $total) * 100) : 0;
    return ['done' => $done, 'failed' => $failed, 'total' => $total, 'pct' => $pct];
}
