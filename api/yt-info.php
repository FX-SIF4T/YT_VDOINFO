<?php

/* =============================================
* _______________ AUTHOR SIFAT  ____________
============================================= */

if (!isset($_GET['url'])) { goto page; }
header('Content-Type: application/json');

parse_str(parse_url($_GET['url'], PHP_URL_QUERY), $urlParams);
$videoId = $urlParams['v'] ?? '';

if (!$videoId) {if (preg_match('#youtu\.be/([a-zA-Z0-9_-]{11})#', $_GET['url'], $matches)) {$videoId = $matches[1];
    }
}

if (!$videoId) {echo json_encode(['error' => 'Invalid YouTube video URL.']);
    exit;
}

$apiUrl = "https://ytapi.apps.mattw.io/v3/videos?key=foo1&quotaUser=randomQuotaUser123&part=snippet,statistics,contentDetails,status,player&id={$videoId}";

$options = [
    "http" => [
        "header" => [
            "User-Agent: Mozilla/5.0",
            "Accept: application/json"
        ]
    ]
];

$context = stream_context_create($options);
$response = file_get_contents($apiUrl, false, $context);

if ($response === FALSE) {echo json_encode(['error' => 'Failed to fetch video data.']);
    exit;
}

$data = json_decode($response, true);


if (empty($data['items'][0])) {echo json_encode(['error' => 'Video not found.']);
    exit;
}

$video = $data['items'][0];

$output = ["Video_ID"       => $video['id'],
    "Title"          => $video['snippet']['title'],
    "Channel"        => $video['snippet']['channelTitle'],
    "Published_At"   => $video['snippet']['publishedAt'],
    "Description"    => $video['snippet']['description'],
    "Thumbnail"      => $video['snippet']['thumbnails']['high']['url'],
    "Duration"       => $video['contentDetails']['duration'],
    "Definition"     => $video['contentDetails']['definition'],
    "View_Count"     => $video['statistics']['viewCount'],
    "Comment_Count"  => $video['statistics']['commentCount'],
    "Status"         => $video['status']['privacyStatus'],
    "Embed_URL"      => "https://www.youtube.com/embed/{$video['id']}"
];

echo json_encode($output, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
exit;

page:
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="apple-mobile-web-app-capable" content="yes"><meta name="theme-color" content="#f2f2f7">
<title>VIDEO INFO</title>
<style>
:root{--bg:#f2f2f7;--card:#fff;--text:#000;--sub:#8e8e93;--sep:rgba(60,60,67,.18);--blue:#007aff;--red:#ff3b30;--fill:rgba(118,118,128,.12)}
@media(prefers-color-scheme:dark){:root{--bg:#000;--card:#1c1c1e;--text:#fff;--sub:#8e8e93;--sep:rgba(84,88,92,.6);--blue:#0a84ff;--red:#ff453a;--fill:rgba(118,118,128,.24)}}
*{box-sizing:border-box;margin:0;padding:0;-webkit-tap-highlight-color:transparent}
body{font-family:-apple-system,BlinkMacSystemFont,"SF Pro Text","Helvetica Neue",sans-serif;background:var(--bg);color:var(--text);min-height:100vh;min-height:100dvh;-webkit-font-smoothing:antialiased;padding-bottom:env(safe-area-inset-bottom);display:flex;flex-direction:column}
.nav{position:sticky;top:0;z-index:5;padding:calc(env(safe-area-inset-top) + 10px) 20px 8px;background:color-mix(in srgb,var(--bg) 75%,transparent);backdrop-filter:saturate(180%) blur(20px);-webkit-backdrop-filter:saturate(180%) blur(20px)}
.nav h1{font-size:34px;font-weight:700;letter-spacing:.3px}
.wrap{max-width:560px;width:100%;margin:0 auto;padding:0 16px;flex:1;display:flex;flex-direction:column}
#out{flex:1}
.search{display:flex;align-items:center;gap:8px;background:var(--fill);border-radius:10px;padding:0 10px;height:38px;margin-top:8px}
.search svg{flex:none;opacity:.5}.search input{flex:1;min-width:0;border:0;background:none;font-size:17px;color:var(--text);outline:none}
.btn{display:block;width:100%;margin-top:14px;height:50px;border:0;border-radius:14px;background:var(--blue);color:#fff;font-size:17px;font-weight:600;font-family:inherit;cursor:pointer;transition:transform .15s,opacity .15s}
.btn:active{transform:scale(.97);opacity:.8}
.hint{color:var(--sub);font-size:13px;text-align:center;margin-top:10px}
.sec{margin-top:28px}.sec-t{font-size:13px;color:var(--sub);text-transform:uppercase;padding:0 16px 7px}
.group{background:var(--card);border-radius:12px;overflow:hidden}
.row{display:flex;justify-content:space-between;align-items:center;gap:12px;min-height:44px;padding:11px 16px;font-size:17px;position:relative}
.row+.row::before{content:"";position:absolute;top:0;left:16px;right:0;height:.5px;background:var(--sep)}
.row span:last-child{color:var(--sub);text-align:right}
.row a{color:var(--blue);text-decoration:none}
.media{border-radius:12px;overflow:hidden;background:#000}.media iframe{width:100%;aspect-ratio:16/9;border:0;display:block}
.title{font-size:22px;font-weight:700;margin:16px 4px 4px;line-height:1.25}.ch{color:var(--red);font-size:15px;font-weight:600;margin:0 4px}
.desc{padding:12px 16px;font-size:15px;line-height:1.45;white-space:pre-wrap;max-height:240px;overflow:auto;color:var(--text)}
.err{margin-top:20px;background:var(--card);border-radius:12px;padding:14px 16px;color:var(--red);font-size:15px;text-align:center}
.spin{margin:40px auto;width:28px;height:28px;border:3px solid var(--fill);border-top-color:var(--sub);border-radius:50%;animation:r .8s linear infinite}@keyframes r{to{transform:rotate(360deg)}}
.fade{animation:f .35s ease}@keyframes f{from{opacity:0;transform:translateY(8px)}}
.ft{margin:40px 0 26px;padding-top:20px;border-top:.5px solid var(--sep);text-align:center}
.ft-brand{display:inline-flex;align-items:center;gap:10px}
.ft-mark{width:32px;height:32px;border-radius:9px;display:grid;place-items:center;color:#fff;background:linear-gradient(135deg,var(--blue),color-mix(in srgb,var(--blue) 55%,var(--red)));box-shadow:0 5px 14px -5px color-mix(in srgb,var(--blue) 65%,transparent)}
.ft-txt{display:flex;flex-direction:column;align-items:flex-start;line-height:1.2}
.ft-name{font-size:15px;font-weight:600;letter-spacing:.35px}
.ft-tag{font-size:10px;color:var(--sub);text-transform:uppercase;letter-spacing:.8px;margin-top:2px}
.ft-copy{margin-top:13px;font-size:12px;color:var(--sub)}
.ft-copy b{font-weight:600;color:var(--text)}
</style></head><body>
<div class="nav"><div class="wrap" style="padding:0"><h1>VIDEO INFO</h1>
<form id="f"><label class="search"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
<input id="u" type="url" placeholder="Paste YouTube link" required autocomplete="off"></label></form></div></div>
<div class="wrap"><button class="btn" form="f">GET INFO</button><p class="hint">Works with youtube.com and youtu.be links</p>
<div id="out"></div>
<footer class="ft">
<div class="ft-brand"><span class="ft-mark"><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg></span>
<span class="ft-txt"><span class="ft-name">SIFAT</span><span class="ft-tag">Design &amp; Development</span></span></div>
<p class="ft-copy">&copy; <?php echo date('Y'); ?> <b>SIFAT</b> &middot; ALL RIGHTS RESERVED</p>
</footer></div>
<script>
const fmt=n=>Number(n||0).toLocaleString();
const dur=d=>{const m=(d||'').match(/PT(?:(\d+)H)?(?:(\d+)M)?(?:(\d+)S)?/)||[];const h=+m[1]||0,mi=+m[2]||0,se=+m[3]||0;return (h?h+':'+String(mi).padStart(2,'0'):mi)+':'+String(se).padStart(2,'0')};
const esc=s=>String(s??'').replace(/[&<>"]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
const row=(a,b)=>`<div class="row"><span>${a}</span><span>${b}</span></div>`;
f.onsubmit=async e=>{e.preventDefault();u.blur();out.innerHTML='<div class="spin"></div>';
try{const r=await fetch('?url='+encodeURIComponent(u.value));const v=await r.json();
if(v.error){out.innerHTML='<div class="err fade">'+esc(v.error)+'</div>';return}
out.innerHTML=`<div class="fade"><div class="sec media"><iframe src="${esc(v.Embed_URL)}" allowfullscreen></iframe></div>
<div class="title">${esc(v.Title)}</div><div class="ch">${esc(v.Channel)}</div>
<div class="sec"><div class="sec-t">Statistics</div><div class="group">
${row('Views',fmt(v.View_Count))}${row('Comments',fmt(v.Comment_Count))}${row('Duration',dur(v.Duration))}</div></div>
<div class="sec"><div class="sec-t">Details</div><div class="group">
${row('Published',new Date(v.Published_At).toLocaleDateString(undefined,{day:'numeric',month:'short',year:'numeric'}))}
${row('Quality',esc(v.Definition).toUpperCase())}${row('Status',esc(v.Status).replace(/^./,c=>c.toUpperCase()))}${row('Video ID',esc(v.Video_ID))}</div></div>
<div class="sec"><div class="sec-t">Description</div><div class="group"><div class="desc">${esc(v.Description)||'No description'}</div></div></div>
<div class="sec"><div class="group"><div class="row"><a href="${esc(v.Thumbnail)}" target="_blank">Open Thumbnail</a></div>
<div class="row"><a href="?url=${encodeURIComponent(u.value)}" target="_blank">View JSON</a></div></div></div></div>`}
catch(x){out.innerHTML='<div class="err fade">Something went wrong. Try again.</div>'}};
</script></body></html>
