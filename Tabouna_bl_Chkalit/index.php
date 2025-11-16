<?php
// index.php - Minimal/no-hint Base64 Cookie CTF
// - Sets a base64 cookie named "auth" to "user" on first visit (silently).
// - Reveals the flag only if base64_decode(cookie) === "admin".
// - Does not display cookie, base64, decoded value, or any hints.

$cookieName = 'auth';
$defaultPlain = 'user';
$defaultB64  = base64_encode($defaultPlain);

// If cookie missing, set it (expires in 1 day). Not HttpOnly to allow solver editing via tools if desired.
if (!isset($_COOKIE[$cookieName])) {
    setcookie($cookieName, $defaultB64, time() + 86400, "/", "", false, false);
    // reload so cookie is available on next request
    header("Location: " . $_SERVER['REQUEST_URI']);
    exit;
}

$b64 = isset($_COOKIE[$cookieName]) ? trim($_COOKIE[$cookieName]) : '';
$decoded = '';
if ($b64 !== '') {
    // strict decode; false on invalid base64
    $decoded = base64_decode($b64, true);
    if ($decoded === false) {
        $decoded = null;
    }
}

// load flag from environment (docker-compose)
$flag = getenv('CTF_FLAG') ?: 'Securinets{c00k13s_b45364}';

?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Challenge</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <style>
    html,body{height:100%;margin:0;font-family:Inter,system-ui,-apple-system,"Segoe UI",Roboto,Arial;background:#0b1220;color:#e6eef6;display:flex;align-items:center;justify-content:center}
    .card{max-width:720px;padding:28px;border-radius:12px;background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));box-shadow:0 10px 30px rgba(2,6,23,0.6);text-align:center}
    h1{margin:0 0 8px 0}
    p{margin:8px 0;color:#b7c2ce}
    .flag{display:inline-block;margin-top:12px;padding:10px 14px;border-radius:8px;background:#042029;color:#b9f6e9;font-family:monospace}
    .placeholder{height:220px;border-radius:8px;background:linear-gradient(180deg,#071126,#071022);display:flex;align-items:center;justify-content:center;margin-top:18px;border:1px solid rgba(255,255,255,0.02)}
    img{max-height:200px;max-width:100%;object-fit:contain}
  </style>
</head>
<body>
  <main class="card" role="main" aria-live="polite">
    <h1>Welcome</h1>

    <?php if ($decoded === 'admin'): ?>
      <p>Flag:</p>
      <div class="flag" role="status" aria-label="flag"><?php echo htmlspecialchars($flag, ENT_QUOTES | ENT_SUBSTITUTE); ?></div>
    <?php else: ?>
      <p>Please proceed.</p>

      <div class="placeholder" aria-hidden="false">
        <!-- Image placeholder; put your image at /static/placeholder.png or in the document root -->
        <img src="https://i.scdn.co/image/ab6761610000e5eba3a7cba23d68a4e73c3b8155" alt="Challenge image placeholder" onerror="this.style.display='none'">
      </div>
    <?php endif; ?>

  </main>
</body>
</html>
