<?php
declare(strict_types=1);
/**
 * Menacing Web-CTF (hard mode).
 * Commands must be encoded by: reverse(command_string) then base64-encode(that).
 * Example (developer helper): echo -n 'ls -la' | rev | base64
 *
 * Allowed commands (implemented safely in PHP): ls, cat, grep, ping, find
 * No raw shell execution; path-safeguards remain.
 */

define('SANDBOX_DIR', '/home/ctf/sandbox');

function respond($html) {
    echo $html;
    exit;
}

function safe_path(string $path): ?string {
    $path = str_replace("\0", '', $path);
    if ($path === '' || $path === '.' ) {
        $real = realpath(SANDBOX_DIR);
        return $real !== false ? $real : null;
    }
    $joined = SANDBOX_DIR . '/' . ltrim($path, '/');
    $real = realpath($joined);
    if ($real === false) return null;
    $sandboxReal = realpath(SANDBOX_DIR);
    if ($sandboxReal === false) return null;
    if (strpos($real, $sandboxReal) === 0) return $real;
    return null;
}

function do_ls($arg) {
    $target = $arg ?: '.';
    $path = safe_path($target);
    if ($path === null) return "ls: cannot access '$target': Permission denied or not found.\n";
    if (!is_dir($path)) return "ls: not a directory: $target\n";
    $items = array_values(array_diff(scandir($path), ['.', '..']));
    $out = "";
    foreach ($items as $it) {
        $full = $path . '/' . $it;
        if (is_dir($full)) $out .= $it . "/\n"; else $out .= $it . "\n";
    }
    return $out === "" ? "\n" : $out;
}

function do_cat($arg) {
    if (!$arg) return "cat: missing file operand\n";
    $path = safe_path($arg);
    if ($path === null || !is_file($path)) return "cat: $arg: No such file or permission denied\n";
    $contents = file_get_contents($path);
    if ($contents === false) return "cat: error reading $arg\n";
    if (strlen($contents) > 20000) {
        return substr($contents, 0, 20000) . "\n...[truncated]...\n";
    }
    return $contents . "\n";
}

function do_grep($pattern, $filename = null) {
    if (!$pattern) return "grep: missing search pattern\n";
    $pattern_raw = $pattern;
    $files = [];
    if ($filename) {
        $f = safe_path($filename);
        if ($f === null || !is_file($f)) return "grep: $filename: No such file or permission denied\n";
        $files[] = $f;
    } else {
        $dir = safe_path('.');
        if ($dir === null) return "grep: sandbox not available\n";
        foreach (scandir($dir) as $it) {
            if ($it === '.' || $it === '..') continue;
            $full = $dir . '/' . $it;
            if (is_file($full)) $files[] = $full;
        }
    }

    $is_regex = false;
    if (strlen($pattern) >= 2 && $pattern[0] === '/' && strrpos($pattern, '/') > 0) {
        $is_regex = true;
    }

    $out = "";
    foreach ($files as $file) {
        $lines = file($file, FILE_IGNORE_NEW_LINES);
        if ($lines === false) continue;
        foreach ($lines as $n => $line) {
            if ($is_regex) {
                $ok = @preg_match($pattern, $line);
                if ($ok) $out .= basename($file) . ":" . ($n+1) . ":" . $line . "\n";
            } else {
                if (strpos($line, $pattern_raw) !== false) {
                    $out .= basename($file) . ":" . ($n+1) . ":" . $line . "\n";
                }
            }
        }
    }
    return $out === "" ? "grep: no matches\n" : $out;
}

function do_find($start = '.') {
    $path = safe_path($start);
    if ($path === null) return "find: cannot access '$start': Permission denied or not found.\n";
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path));
    $out = "";
    foreach ($it as $file) {
        $name = $file->getFilename();
        if ($name === '.' || $name === '..') continue;
        $out .= ltrim(str_replace(realpath(SANDBOX_DIR), '', $file->getPathname()), '/') . "\n";
    }
    return $out === "" ? "\n" : $out;
}

function do_ping($host) {
    if (!$host) return "ping: missing host operand\n";
    $ip = gethostbyname($host);
    if ($ip === $host) {
        return "PING $host ($ip): 56 data bytes\n--- $host ping statistics ---\n1 packets transmitted, 0 received, 100% packet loss\n";
    }
    $out = "PING $host ($ip): 56 data bytes\n";
    $reachable = false;
    $fp = @fsockopen($ip, 80, $errno, $errstr, 1);
    if ($fp !== false) { $reachable = true; fclose($fp); }
    if ($reachable) {
        $out .= "64 bytes from $ip: icmp_seq=1 ttl=56 time=10.0 ms\n";
        $out .= "\n--- $host ping statistics ---\n1 packets transmitted, 1 received, 0% packet loss\n";
    } else {
        $out .= "\n--- $host ping statistics ---\n1 packets transmitted, 0 received, 100% packet loss\n";
    }
    return $out;
}

// ----------------
// Hard-mode decoding:
// Input must be base64(reverse(command))
// If decoding fails, command will be treated as unknown (no hints).
// ----------------

$raw_input = $_POST['cmd'] ?? '';
$raw_input = trim($raw_input);

// Attempt strict base64 decode
$decoded = @base64_decode($raw_input, true);
if ($decoded === false) {
    // invalid encoded input -> fake command not found (no hint)
    $cmd = '__unknown__';
} else {
    // reverse to recover the original command string
    $cmd = strrev($decoded);
}

// parse and run whitelisted commands
$result = '';
if ($cmd === '' || $cmd === '__unknown__') {
    // Keep response generic so players get no encoding hints
    if ($cmd === '') {
        $result = "Welcome.\n";
    } else {
        $result = "command not found\n";
    }
} else {
    $parts = preg_split('/\s+/', $cmd, 3);
    $bin = $parts[0];
    $arg1 = $parts[1] ?? null;
    $arg2 = $parts[2] ?? null;

    switch ($bin) {
        case 'ls':
            $result = do_ls($arg1);
            break;
        case 'cat':
            $result = do_cat($arg1);
            break;
        case 'grep':
            $result = do_grep($arg1, $arg2);
            break;
        case 'find':
            $result = do_find($arg1 ?: '.');
            break;
        case 'ping':
            $result = do_ping($arg1);
            break;
        default:
            $result = "$bin: command not found\n";
            break;
    }
}

// UI: menacing, minimal, no hints
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>— /dev/void — (hard)</title>
<style>
:root{
  --bg:#0b0b0b;
  --panel:#0f1011;
  --accent:#8a0000;
  --muted:#8f8f8f;
}
html,body{height:100%;margin:0;font-family:ui-monospace,monospace,monospace;background:radial-gradient(circle at 10% 10%, rgba(138,0,0,0.03), transparent 10%), var(--bg);color:#eee}
.container{max-width:960px;margin:40px auto;padding:24px;background:linear-gradient(180deg, rgba(255,255,255,0.02), transparent);border-radius:8px;box-shadow:0 10px 40px rgba(0,0,0,0.7);border:1px solid rgba(255,255,255,0.02)}
.header{display:flex;align-items:center;gap:12px}
.logo{width:56px;height:56px;border-radius:8px;background:linear-gradient(135deg, rgba(138,0,0,0.15), rgba(0,0,0,0.2));display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--accent);font-size:20px}
.title{font-size:20px;letter-spacing:2px}
.terminal{margin-top:18px;background:var(--panel);padding:16px;border-radius:6px;min-height:320px;position:relative;overflow:auto;border:1px solid rgba(255,0,0,0.04)}
.form{display:flex;gap:8px;margin-top:12px}
.input{flex:1;background:#070707;border:1px solid rgba(255,255,255,0.03);padding:10px;border-radius:6px;color:#ddd;font-family:ui-monospace,monospace}
.btn{background:var(--accent);border:none;padding:10px 14px;border-radius:6px;color:#111;font-weight:700;cursor:pointer}
.output{white-space:pre-wrap;font-family:ui-monospace,monospace;color:#bdbdbd;max-height:420px;overflow:auto}
.footer{margin-top:12px;color:var(--muted);font-size:13px}
.notice{position:absolute;right:12px;top:12px;color:rgba(255,0,0,0.25);font-weight:700;letter-spacing:1px}
</style>
</head>
<body>
<div class="container" role="main" aria-label="Menacing terminal">
  <div class="header">
    <div class="logo">VOID</div>
    <div>
      <div class="title">/dev/void</div>
      <div style="color:var(--muted);font-size:13px">enter encoded commands (base 64 ???)</div>
    </div>
  </div>

  <div class="terminal" id="terminal">
    <div class="notice">ACCESS</div>
    <div class="output" id="output"><?= htmlspecialchars($result, ENT_QUOTES | ENT_SUBSTITUTE) ?></div>
  </div>

  <form method="post" class="form" onsubmit="document.getElementById('output').textContent='…thinking…';">
    <input name="cmd" class="input" autocomplete="off" placeholder="> " autofocus />
    <button class="btn" type="submit">run</button>
  </form>

  <div class="footer">— nothing else. —</div>
<img src="https://media.tenor.com/WMk8C8ucWqIAAAAM/watching-tv-boring.gif" alt="" style="display:block;margin:20px auto 0;max-width:90%;height:auto;border-radius:6px;opacity:0.95" />
</div>
</body>
</html>
