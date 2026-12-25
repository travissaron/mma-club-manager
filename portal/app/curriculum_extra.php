<?php
/**
 * MMA Gym Manager — Native Curriculum, Cage & Fight Camp Libraries (MIT)
 *
 * Covers the 4 MMA Phases (Striking, Wrestling/Takedowns, Cage Clinch, Ground),
 * Unified Rules Scoring, Amateur vs Pro rules, and Fight Camp & Weight Management.
 */
declare(strict_types=1);

function mma_principles_and_etiquette(): array {
    return [
        'pillars' => [
            ['title' => 'Seamless Range Integration', 'desc' => 'Connect striking, level-change takedowns, cage clinch, and ground transitions into one unified game.'],
            ['title' => 'Smart Sparring & Brain Health', 'desc' => 'Keep hard sparring rare and supervised; prioritise technical flow, 16oz gloves, shin guards, and headgear.'],
            ['title' => 'Safe Weight & Hydration', 'desc' => 'Track walk-around vs fight weight responsibly; avoid dangerous dehydration cuts, especially for Juniors and Cadets.'],
            ['title' => 'Respect the Tap & Ref', 'desc' => 'Release submissions immediately on the tap and obey referee stoppages without hesitation.'],
        ],
        'etiquette' => [
            'Clean wraps, mouthguard, groin guard, and wiped-down shin/16oz gloves for every sparring session.',
            'Match power to your partner—technical sparring means 30–50% intensity.',
            'Communicate injuries before rounds start; tap early to chokes and joint locks.',
            'Never train with open skin infections or without coach approval for live MMA rounds.',
        ],
    ];
}

function mma_phases_library(): array {
    return [
        'striking' => [
            'title' => 'Phase 1: Striking (Boxing, Muay Thai & Distance)',
            'items' => [
                ['name' => 'Stance, Footwork & Guard', 'en' => 'High/hybrid MMA guard, checking low kicks, angling off the cage', 'grade' => 'Level 1'],
                ['name' => 'Jab-Cross-Hook-Low Kick Chains', 'en' => 'Setting up leg kicks behind punches and exiting off-line', 'grade' => 'Level 1–2'],
                ['name' => 'Counter-Striking & Takedown Threat Feints', 'en' => 'Using level-change feints to open head strikes and vice versa', 'grade' => 'Level 3–4'],
            ],
        ],
        'wrestling' => [
            'title' => 'Phase 2: Wrestling & Takedowns',
            'items' => [
                ['name' => 'Sprawl, Whizzer & Front Headlock Defence', 'en' => 'Hip-back sprawl, crossface, and snapping back to striking range', 'grade' => 'Level 1–2'],
                ['name' => 'Double Leg, Single Leg & Body-Lock Takedowns', 'en' => 'Timed off opponent punches or cage pressure', 'grade' => 'Level 2–3'],
                ['name' => 'Mat Returns & Scramble Recoveries', 'en' => 'Breaking opponent base when they try to wall-walk up', 'grade' => 'Level 3–5'],
            ],
        ],
        'clinch' => [
            'title' => 'Phase 3: Cage Clinch & Wall-Work',
            'items' => [
                ['name' => 'Underhooks, Collar Tie & Head Position', 'en' => 'Winning the inside line on the cage wall', 'grade' => 'Level 2–3'],
                ['name' => 'Wall-Walk Get-Up (Defensive)', 'en' => 'Hip-heist, underhook, and framing off the fence to stand safely', 'grade' => 'Level 2–4'],
                ['name' => 'Dirty Boxing, Knees & Trips on the Fence', 'en' => 'Short elbows/hooks and inside/outside trips from cage control', 'grade' => 'Level 3–5'],
            ],
        ],
        'ground' => [
            'title' => 'Phase 4: Ground & Pound / Submissions',
            'items' => [
                ['name' => 'Top Half-Guard & Side Control Striking', 'en' => 'Posture, wrist rides, and controlled ground-and-pound openings', 'grade' => 'Level 2–4'],
                ['name' => 'RNC, Arm-Triangle, Guillotine & Armbar', 'en' => 'High-percentage MMA submissions that risk minimal positional loss', 'grade' => 'Level 2–5'],
                ['name' => 'Bottom Survival: Butterfly/Knee-Shield to Stand-Up', 'en' => 'Creating space to sweep or get back to the feet safely', 'grade' => 'Level 1–4'],
            ],
        ],
    ];
}

function mma_fight_camp_and_rules(): array {
    return [
        'scoring' => [
            ['criteria' => '10-Point Must System (Effective Striking & Grappling)', 'desc' => 'Judges score rounds 10–9 (or 10–8 for dominant rounds) prioritizing legal impactful strikes and submission/control threats.'],
            ['criteria' => 'Effective Aggressiveness & Fighting Area Control', 'desc' => 'Evaluated only when striking and grappling are completely even in a round.'],
            ['criteria' => 'Amateur vs. Pro Rulesets', 'desc' => 'Amateur MMA typically uses 3×3 min rounds with shin guards and restricted elbows/knees to head; Pro uses 3×5 min (5×5 title) with 4oz gloves.'],
            ['criteria' => '6–8 Week Fight Camp & Medicals', 'desc' => 'Track weekly sparring load, conditioning taper, walk-around weight, bloods/ophthalmology, and commission compliance.'],
        ],
        'divisions' => 'Age divisions follow Juniors (Under 13 non-contact/grappling), Cadets (Teens 13–17), Seniors (18+ Amateur & Pro), and Veterans (35+).',
    ];
}

function adaptive_descriptions_library(): array {
    static $cache = null;
    if ($cache !== null) return $cache;
    $path = __DIR__ . '/data/adaptive-descriptions.json';
    if (!is_file($path)) {
        return $cache = ['meta' => [], 'pathways' => []];
    }
    $decoded = json_decode((string)file_get_contents($path), true);
    return $cache = is_array($decoded) ? $decoded : ['meta' => [], 'pathways' => []];
}

function all_technique_names(): array {
    $names = [];
    foreach (grades() as $g) {
        foreach ($g['sections'] as $sec) {
            foreach ($sec['items'] as $item) {
                $names[] = $item['label'];
            }
        }
    }
    foreach (mma_phases_library() as $cat) {
        foreach ($cat['items'] as $item) {
            $names[] = $item['name'] . ' — ' . $item['en'];
        }
    }
    return array_values(array_unique($names));
}
