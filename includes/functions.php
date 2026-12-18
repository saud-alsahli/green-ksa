<?php
require_once __DIR__ . '/db.php';

/* ---------- output / navigation helpers ---------- */
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function redirect(string $url): void { header('Location: ' . $url); exit; }

/* ---------- CSRF protection ---------- */
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_ok(?string $t): bool { return is_string($t) && isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $t); }

/* ---------- flash messages ---------- */
function flash(string $type, string $msg): void { $_SESSION['flash'] = ['type' => $type, 'msg' => $msg]; }
function take_flash(): ?array { $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }

/* ---------- authentication ---------- */
function current_user(): ?array {
    static $u = false;
    if ($u === false) {
        $u = null;
        if (!empty($_SESSION['user_id'])) {
            $s = db()->prepare('SELECT id, full_name, username, email FROM users WHERE id = ?');
            $s->execute([$_SESSION['user_id']]);
            $u = $s->fetch() ?: null;
        }
    }
    return $u;
}
function require_login(): array {
    $u = current_user();
    if (!$u) { flash('error', 'Please sign in first to open that page.'); redirect('login.php'); }
    return $u;
}

/* ---------- validation (same rules as Assignments 1 & 2) ---------- */
function valid_password(string $p): ?string {
    if (strlen($p) < 8)               return 'Password must be at least 8 characters.';
    if (!preg_match('/[0-9]/', $p))   return 'Password must contain at least one number.';
    if (!preg_match('/[A-Z]/', $p))   return 'Password must contain at least one uppercase letter.';
    return null;
}
function new_captcha(): string {
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
    $c = '';
    for ($i = 0; $i < 6; $i++) $c .= $chars[random_int(0, strlen($chars) - 1)];
    return $_SESSION['captcha'] = $c;
}

/* ---------- UI helpers ---------- */
function stars(int $n): string {
    $n = max(0, min(5, $n));
    return '<span class="stars" aria-label="' . $n . ' out of 5">' . str_repeat('★', $n) . '<span class="off">' . str_repeat('★', 5 - $n) . '</span></span>';
}

/* =====================================================================
   AI FEATURE 1 – Recommendation engine (content-based filtering)
   Scores every initiative by how many of the user's interests / survey
   choices appear in the initiative's keywords.
   ===================================================================== */
function recommend_for_user(int $userId, int $limit = 4): array {
    $terms = [];                                        // term => weight
    $q = db()->prepare('SELECT i.name FROM user_interests ui JOIN interests i ON i.id = ui.interest_id WHERE ui.user_id = ?');
    $q->execute([$userId]);
    foreach ($q->fetchAll(PDO::FETCH_COLUMN) as $n) $terms[strtolower($n)] = 2;      // registered interests: weight 2

    $q = db()->prepare('SELECT topics, practices FROM survey_responses WHERE user_id = ? ORDER BY id DESC LIMIT 1');
    $q->execute([$userId]);
    if ($r = $q->fetch()) {
        foreach (array_merge(explode(',', $r['topics']), explode(',', $r['practices'])) as $t) {
            $t = strtolower(trim($t));
            if ($t !== '') $terms[$t] = ($terms[$t] ?? 0) + 1;                       // survey choices: weight 1
        }
    }
    $total = array_sum($terms);
    $out = [];
    foreach (db()->query('SELECT * FROM initiatives')->fetchAll() as $row) {
        $hay = strtolower($row['title'] . ' ' . $row['keywords'] . ' ' . $row['category']);
        $score = 0; $why = [];
        foreach ($terms as $t => $w) {
            if (strpos($hay, $t) !== false || strpos($hay, rtrim($t, 's')) !== false) { $score += $w; $why[] = $t; }
        }
        if ($score > 0) { $row['match'] = $total ? (int)round(100 * $score / $total) : 0; $row['why'] = $why; $out[] = $row; }
    }
    usort($out, fn($a, $b) => $b['match'] <=> $a['match']);
    return array_slice($out, 0, $limit);
}

/* =====================================================================
   AI FEATURE 2 – Chatbot (Natural-language retrieval with TF-IDF and
   cosine similarity over the knowledge_base table)
   ===================================================================== */
function nlp_tokens(string $text): array {
    static $stop = ['a','an','the','is','are','was','were','be','to','of','in','on','for','and','or','it','this','that','with','as','at','by','do','does','did','can','could','you','your','me','my','i','we','what','which','who','how','tell','about','please','more','some','any','there','their','its','from','have','has','will','would','should'];
    preg_match_all('/[a-z0-9]+/', strtolower($text), $m);
    $out = [];
    foreach ($m[0] as $w) {
        if (in_array($w, $stop, true)) continue;
        $w = preg_replace('/(ing|ed|es|s)$/', '', $w) ?: $w;      // light stemming
        $out[] = $w;
    }
    return $out;
}
function chatbot_reply(string $msg): array {
    $m = strtolower(trim($msg));
    if (preg_match('/^(hi|hello|hey|salam|assalam|good (morning|evening))\b/', $m))
        return ['I’m Najm, the Green KSA assistant. Ask me about the Saudi Green Initiative, renewable energy, recycling, water, wildlife or Vision 2030.', 'greeting', 1.0];
    if (preg_match('/\b(thanks|thank you|shukran)\b/', $m))
        return ['You’re welcome! Ask me anything else about a greener Saudi Arabia.', 'thanks', 1.0];
    if (preg_match('/\b(help|what can you do)\b/', $m))
        return ['Try questions such as: “What is the Saudi Green Initiative?”, “How can I recycle at home?”, “What is Vision 2030?” or “Tell me about renewable energy.”', 'help', 1.0];

    $docs = db()->query('SELECT topic, question, answer, keywords FROM knowledge_base')->fetchAll();
    $tok = []; $df = [];
    foreach ($docs as $i => $d) {
        $tok[$i] = nlp_tokens($d['topic'] . ' ' . $d['question'] . ' ' . $d['keywords'] . ' ' . $d['keywords']);
        foreach (array_unique($tok[$i]) as $t) $df[$t] = ($df[$t] ?? 0) + 1;
    }
    $N = max(1, count($docs));
    $vec = function (array $tokens) use ($df, $N) {
        $v = [];
        foreach (array_count_values($tokens) as $t => $c) $v[$t] = (1 + log($c)) * (log(($N + 1) / (($df[$t] ?? 0) + 1)) + 1);
        return $v;
    };
    $q = $vec(nlp_tokens($msg));
    $best = -1; $bestScore = 0.0;
    foreach ($docs as $i => $d) {
        $v = $vec($tok[$i]);
        $dot = 0; foreach ($q as $t => $w) if (isset($v[$t])) $dot += $w * $v[$t];
        $den = sqrt(array_sum(array_map(fn($x) => $x * $x, $q))) * sqrt(array_sum(array_map(fn($x) => $x * $x, $v)));
        $s = $den ? $dot / $den : 0;
        if ($s > $bestScore) { $bestScore = $s; $best = $i; }
    }
    if ($best >= 0 && $bestScore >= 0.12)
        return [$docs[$best]['answer'], $docs[$best]['topic'], round($bestScore, 2)];
    return ['I’m not sure about that yet. I can talk about the Saudi Green Initiative, renewable energy, recycling, water conservation, wildlife, tourism and digital transformation. Try rephrasing your question.', 'unknown', round(max(0, $bestScore), 2)];
}
