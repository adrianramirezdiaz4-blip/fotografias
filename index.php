<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#08111f">
<title>Votación | THE FIRE CITY ROLEPLAY</title>
<style>
  :root{
    --bg:#07101d;--panel:#0d1a2b;--panel2:#101f33;--line:rgba(148,180,220,.18);
    --text:#f1f6ff;--muted:#9aadc6;--blue:#27a8ff;--cyan:#62e5ff;--gold:#ffc857;
    --green:#3cdb91;--red:#ff647c;--shadow:0 18px 50px rgba(0,0,0,.34);--radius:20px;
  }
  *{box-sizing:border-box}
  body{margin:0;background:radial-gradient(ellipse at 15% -10%,rgba(31,126,209,.24),transparent 35%),radial-gradient(ellipse at 100% 5%,rgba(255,184,65,.09),transparent 28%),var(--bg);color:var(--text);font:15px/1.5 Inter,Segoe UI,Arial,sans-serif;min-height:100vh}
  button,input,select,textarea{font:inherit}
  button{cursor:pointer}
  .wrap{max-width:1220px;margin:auto;padding:22px}
  .topbar{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:20px}
  .brand{display:flex;align-items:center;gap:12px;min-width:0}
  .brandmark{width:45px;height:45px;border-radius:14px;display:grid;place-items:center;background:linear-gradient(145deg,#087bda,#102d52);border:1px solid rgba(98,229,255,.55);box-shadow:0 0 24px rgba(39,168,255,.22);font-weight:1000;color:white;letter-spacing:-2px}
  .brand h1{font-size:15px;line-height:1.1;margin:0;letter-spacing:.12em}
  .brand small{display:block;color:var(--muted);font-size:10px;letter-spacing:.22em;margin-top:5px}
  .top-actions{display:flex;gap:9px;align-items:center}
  .btn{border:1px solid var(--line);border-radius:12px;padding:10px 15px;color:var(--text);background:#13253b;font-weight:750;transition:.18s ease}
  .btn:hover{transform:translateY(-1px);border-color:rgba(98,229,255,.55)}
  .btn.primary{background:linear-gradient(135deg,#087bd6,#13aee8);border-color:transparent;color:#fff;box-shadow:0 9px 26px rgba(19,174,232,.18)}
  .btn.gold{background:linear-gradient(135deg,#ffb72f,#ffda73);border:0;color:#201503}
  .btn.danger{color:#ffd7de;border-color:rgba(255,100,124,.35);background:rgba(255,100,124,.09)}
  .btn:disabled{opacity:.45;cursor:not-allowed;transform:none}
  .hero{position:relative;overflow:hidden;border:1px solid rgba(98,229,255,.27);border-radius:28px;padding:32px;background:linear-gradient(115deg,rgba(12,42,74,.97),rgba(9,22,38,.94) 58%,rgba(42,35,20,.92));box-shadow:var(--shadow);margin-bottom:20px}
  .hero:after{content:"";position:absolute;width:360px;height:360px;border-radius:50%;right:-115px;top:-190px;background:rgba(39,168,255,.16);filter:blur(12px)}
  .hero-content{position:relative;z-index:1;max-width:780px}
  .eyebrow{display:inline-flex;align-items:center;gap:8px;color:var(--cyan);font-size:11px;font-weight:900;letter-spacing:.18em;text-transform:uppercase}
  .dot{width:7px;height:7px;border-radius:50%;background:var(--green);box-shadow:0 0 12px var(--green)}
  .hero h2{font-size:clamp(30px,5vw,54px);line-height:1.02;letter-spacing:-.045em;margin:13px 0 12px;font-weight:950}
  .hero h2 span{color:var(--gold);text-shadow:0 3px 20px rgba(255,200,87,.2)}
  .hero p{color:#bdcde0;margin:0;max-width:690px;font-size:16px}
  .hero-chips{display:flex;flex-wrap:wrap;gap:8px;margin-top:21px}
  .chip{border:1px solid rgba(133,188,233,.25);background:rgba(8,18,31,.45);border-radius:999px;padding:7px 11px;color:#d8e9fb;font-size:12px;font-weight:750}
  .notice{display:flex;gap:12px;align-items:flex-start;padding:15px 17px;border-radius:16px;background:rgba(255,200,87,.08);border:1px solid rgba(255,200,87,.25);color:#f6e6c4;margin-bottom:20px}
  .notice b{color:#ffcf69}
  .notice .symbol{font-size:21px;line-height:1}
  .stats{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:20px}
  .stat{background:linear-gradient(145deg,rgba(16,34,55,.9),rgba(10,22,37,.9));border:1px solid var(--line);border-radius:17px;padding:16px 18px}
  .stat .label{font-size:11px;color:var(--muted);font-weight:800;letter-spacing:.1em;text-transform:uppercase}
  .stat .value{font-weight:950;font-size:27px;margin-top:3px;letter-spacing:-.03em}
  .section-head{display:flex;justify-content:space-between;align-items:end;gap:12px;margin:25px 0 13px}
  .section-head h3{margin:0;font-size:21px;letter-spacing:-.025em}
  .section-head p{margin:4px 0 0;color:var(--muted);font-size:13px}
  .status{font-size:11px;text-transform:uppercase;letter-spacing:.1em;font-weight:900;padding:7px 11px;border-radius:999px;background:rgba(60,219,145,.1);border:1px solid rgba(60,219,145,.3);color:#8df2c0}
  .status.closed{background:rgba(255,100,124,.1);border-color:rgba(255,100,124,.3);color:#ff9dad}
  .winner{background:linear-gradient(120deg,rgba(35,50,69,.97),rgba(18,28,43,.98));border:1px solid rgba(255,200,87,.45);border-radius:22px;padding:20px;display:grid;grid-template-columns:auto 1fr auto;gap:18px;align-items:center;box-shadow:0 14px 36px rgba(0,0,0,.2);margin-bottom:20px}
  .crown{width:66px;height:66px;border-radius:19px;display:grid;place-items:center;background:linear-gradient(145deg,#ffc857,#c48623);color:#241703;font-size:31px;box-shadow:0 8px 26px rgba(255,200,87,.18)}
  .winner .kicker{font-size:10px;color:var(--gold);font-weight:950;letter-spacing:.16em;text-transform:uppercase}
  .winner h3{margin:3px 0 2px;font-size:25px;line-height:1.1}
  .winner p{margin:0;color:var(--muted);font-size:12px}
  .winner-count{text-align:right}.winner-count strong{display:block;font-size:29px;line-height:1;color:var(--gold)}.winner-count span{font-size:11px;color:var(--muted);font-weight:800;text-transform:uppercase;letter-spacing:.1em}
  .voter-box{background:rgba(13,26,43,.85);border:1px solid var(--line);border-radius:18px;padding:18px;margin:0 0 16px}
  .voter-box h4{margin:0 0 5px;font-size:16px}.voter-box p{margin:0 0 13px;color:var(--muted);font-size:13px}
  .fieldrow{display:flex;gap:9px;align-items:stretch}.fieldrow input{flex:1;min-width:0}
  input,select,textarea{width:100%;background:#081421;border:1px solid rgba(139,174,214,.25);border-radius:11px;padding:11px 12px;color:var(--text);outline:none}
  input:focus,select:focus,textarea:focus{border-color:var(--cyan);box-shadow:0 0 0 3px rgba(98,229,255,.1)}
  input::placeholder,textarea::placeholder{color:#71859e}
  .help{font-size:11px!important;color:#8397af!important;margin-top:8px!important}
  .lockbox{display:flex;align-items:center;gap:11px;border:1px solid rgba(60,219,145,.25);background:rgba(60,219,145,.07);padding:13px 15px;border-radius:14px;color:#c9f8df;margin-bottom:16px}
  .lockbox .lockicon{font-size:22px}
  .grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
  .candidate{background:linear-gradient(155deg,rgba(17,34,55,.96),rgba(10,22,37,.98));border:1px solid var(--line);border-radius:19px;padding:17px;position:relative;overflow:hidden;min-width:0}
  .candidate:hover{border-color:rgba(98,229,255,.34)}
  .candidate-head{display:flex;gap:12px;align-items:center;margin-bottom:12px}
  .avatar{width:48px;height:48px;border-radius:15px;display:grid;place-items:center;background:linear-gradient(145deg,#0e8bdc,#12375e);font-weight:950;font-size:20px;color:white;flex-shrink:0;border:1px solid rgba(98,229,255,.28)}
  .candidate h4{margin:0;font-size:17px;line-height:1.15;overflow-wrap:anywhere}
  .candidate .platform{font-size:11px;color:var(--cyan);font-weight:850;margin-top:4px}
  .candidate .bio{font-size:12px;color:#aabbd0;min-height:50px;margin:9px 0 12px}
  .candidate a{color:#79d8ff;text-decoration:none;font-size:11px;font-weight:800;margin-right:12px}.candidate a:hover{text-decoration:underline}
  .vote-line{display:flex;justify-content:space-between;align-items:center;margin:14px 0 7px;font-size:12px;color:#c4d3e4}
  .vote-line strong{color:white;font-size:15px}
  .progress{height:8px;background:#07111e;border-radius:99px;overflow:hidden;border:1px solid rgba(255,255,255,.05)}
  .progress span{display:block;height:100%;background:linear-gradient(90deg,#078cdb,#5ee6ff);border-radius:99px;transition:width .3s}
  .candidate .btn{width:100%;margin-top:14px}
  .rank{position:absolute;right:13px;top:13px;color:#93a9c2;font-size:10px;font-weight:950;letter-spacing:.1em}
  .empty{grid-column:1/-1;text-align:center;padding:38px 20px;border:1px dashed rgba(139,174,214,.25);border-radius:18px;color:var(--muted)}
  .rules{display:grid;grid-template-columns:1fr 1fr;gap:13px;margin:25px 0}
  .rule{background:rgba(12,25,41,.8);border:1px solid var(--line);border-radius:17px;padding:16px}
  .rule h4{margin:0 0 7px;font-size:14px}.rule p{margin:0;color:var(--muted);font-size:12px}
  .rule ul{padding-left:18px;margin:8px 0 0;color:#b5c6d9;font-size:12px}.rule li{margin:4px 0}
  footer{border-top:1px solid var(--line);padding:20px 0 8px;margin-top:24px;color:#71869f;font-size:11px;text-align:center}
  .admin{margin-top:23px;border:1px solid rgba(98,229,255,.3);border-radius:23px;background:rgba(9,21,36,.96);padding:20px;box-shadow:var(--shadow)}
  .admin-head{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:15px}.admin-head h3{margin:0;font-size:21px}.admin-head p{margin:4px 0 0;color:var(--muted);font-size:12px}
  .admin-layout{display:grid;grid-template-columns:1.03fr .97fr;gap:15px}
  .admin-card{background:#0d1b2d;border:1px solid var(--line);border-radius:17px;padding:16px;min-width:0}
  .admin-card h4{margin:0 0 13px;font-size:15px}
  .formgrid{display:grid;grid-template-columns:1fr 1fr;gap:10px}.full{grid-column:1/-1}
  label{display:block;font-size:11px;font-weight:850;color:#a8bbd1;margin-bottom:5px}
  textarea{min-height:72px;resize:vertical}
  .checks{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin:12px 0}
  .check{display:flex;gap:8px;align-items:flex-start;color:#b9c9dc;font-size:11px}.check input{width:auto;margin-top:3px;accent-color:#22b8ef}
  .admin-list{display:flex;flex-direction:column;gap:8px;max-height:480px;overflow:auto}
  .admin-item{display:flex;justify-content:space-between;gap:10px;align-items:center;padding:10px;background:#091625;border:1px solid var(--line);border-radius:12px}
  .admin-item strong{display:block;font-size:12px}.admin-item small{color:var(--muted);font-size:10px}
  .admin-item .actions{display:flex;gap:6px;flex-shrink:0}.admin-item .actions button{padding:6px 9px;font-size:10px}
  .admin-tools{display:flex;flex-wrap:wrap;gap:8px;margin-top:13px}
  .admin-tools .btn{font-size:11px;padding:9px 11px}
  .divider{border:0;border-top:1px solid var(--line);margin:15px 0}
  .hidden{display:none!important}
  .modal-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.72);backdrop-filter:blur(8px);display:grid;place-items:center;padding:18px;z-index:50}
  .modal{max-width:420px;width:100%;background:#0d1b2e;border:1px solid rgba(98,229,255,.35);border-radius:21px;padding:22px;box-shadow:0 25px 80px rgba(0,0,0,.55)}
  .modal h3{margin:0 0 6px;font-size:21px}.modal p{color:var(--muted);font-size:12px;margin:0 0 15px}.modal-actions{display:flex;justify-content:flex-end;gap:8px;margin-top:15px}
  .toast{position:fixed;bottom:20px;left:50%;transform:translate(-50%,20px);opacity:0;pointer-events:none;background:#e8f7ff;color:#082035;border-radius:12px;padding:11px 16px;font-weight:850;font-size:12px;box-shadow:var(--shadow);transition:.25s;z-index:70;max-width:calc(100% - 30px);text-align:center}.toast.show{opacity:1;transform:translate(-50%,0)}
  @media(max-width:850px){.grid{grid-template-columns:repeat(2,minmax(0,1fr))}.admin-layout{grid-template-columns:1fr}}
  @media(max-width:580px){.wrap{padding:13px}.topbar{align-items:flex-start}.brand h1{font-size:13px}.top-actions .btn{padding:9px 10px;font-size:12px}.hero{padding:23px 19px}.hero p{font-size:14px}.stats{gap:8px}.stat{padding:12px}.stat .value{font-size:22px}.stat .label{font-size:9px}.winner{grid-template-columns:auto 1fr;gap:12px;padding:15px}.crown{width:52px;height:52px;font-size:25px}.winner-count{grid-column:2;text-align:left}.winner h3{font-size:20px}.grid{grid-template-columns:1fr}.rules{grid-template-columns:1fr}.fieldrow{flex-direction:column}.formgrid{grid-template-columns:1fr}.full{grid-column:auto}.checks{grid-template-columns:1fr}.admin-head{align-items:flex-start;flex-direction:column}}

/* ===== THE FIRE CITY · PROFESSIONAL UI LAYER ===== */
:root{
  --bg:#080d17;--panel:#101a2a;--panel2:#142238;--line:rgba(157,183,218,.16);
  --text:#f4f7fc;--muted:#9eacc1;--blue:#4b9fff;--cyan:#8bd7ff;--gold:#f3c36d;
  --green:#53d6a0;--red:#ff7187;--shadow:0 22px 70px rgba(0,0,0,.34);--radius:22px;
  --surface:rgba(15,26,43,.88);--surface-strong:rgba(19,34,54,.96);
}
html{scroll-behavior:smooth}
body{
  background:
    radial-gradient(ellipse at 8% 0%,rgba(40,117,199,.18),transparent 32%),
    radial-gradient(ellipse at 94% 9%,rgba(236,155,67,.10),transparent 25%),
    linear-gradient(180deg,#080d17 0%,#0a1220 48%,#080e18 100%);
  color:var(--text);font-family:Inter,"Segoe UI",system-ui,-apple-system,Arial,sans-serif;
  letter-spacing:.005em;
}
body:before{content:"";position:fixed;inset:0;pointer-events:none;z-index:-1;opacity:.19;background-image:linear-gradient(rgba(134,169,211,.055) 1px,transparent 1px),linear-gradient(90deg,rgba(134,169,211,.055) 1px,transparent 1px);background-size:44px 44px;mask-image:linear-gradient(to bottom,black,transparent 78%)}
.wrap{max-width:1320px;padding:26px clamp(15px,3vw,34px) 34px}
.topbar{position:relative;padding:5px 0 18px;margin-bottom:22px;border-bottom:1px solid rgba(157,183,218,.12)}
.brand{gap:14px}
.brandmark{width:52px;height:52px;border-radius:17px;background:linear-gradient(145deg,#1d69bd,#10233f 72%);border:1px solid rgba(139,215,255,.43);box-shadow:0 8px 28px rgba(35,132,230,.19),inset 0 1px rgba(255,255,255,.18);font-size:18px;letter-spacing:-1.5px;position:relative}
.brandmark:after{content:"";position:absolute;inset:5px;border:1px solid rgba(255,255,255,.13);border-radius:12px}
.brand h1{font-size:15px;letter-spacing:.15em;font-weight:900}
.brand small{font-size:9px;letter-spacing:.24em;color:#8295ae}
.top-actions{gap:10px}
.top-actions:before{content:"ELECCIÓN COMUNITARIA";font-size:9px;letter-spacing:.16em;font-weight:900;color:#7489a5;margin-right:7px}
.btn{border-radius:12px;padding:11px 15px;background:rgba(23,39,61,.9);border-color:rgba(157,183,218,.18);font-size:12px;letter-spacing:.01em;box-shadow:0 3px 10px rgba(0,0,0,.08)}
.btn:hover{transform:translateY(-2px);border-color:rgba(139,215,255,.52);box-shadow:0 9px 22px rgba(0,0,0,.18)}
.btn.primary{background:linear-gradient(135deg,#277bd3,#329ee9);box-shadow:0 9px 25px rgba(39,135,220,.2)}
.btn.gold{background:linear-gradient(135deg,#e5aa49,#f5d28b);color:#251a09;box-shadow:0 8px 20px rgba(229,170,73,.15)}
.btn.danger{background:rgba(151,44,64,.13);border-color:rgba(255,113,135,.25);color:#ffbec8}
.hero{display:grid;grid-template-columns:minmax(0,1.55fr) minmax(220px,.65fr);align-items:center;gap:30px;position:relative;isolation:isolate;overflow:hidden;border:1px solid rgba(112,173,233,.24);border-radius:28px;padding:clamp(24px,4vw,42px);background:linear-gradient(112deg,rgba(15,42,72,.98),rgba(12,26,45,.97) 61%,rgba(48,37,25,.94));box-shadow:var(--shadow);margin-bottom:18px}
.hero:before{content:"";position:absolute;z-index:-1;width:470px;height:470px;right:10%;top:-340px;border:1px solid rgba(139,215,255,.16);border-radius:50%;box-shadow:0 0 0 42px rgba(139,215,255,.025),0 0 0 85px rgba(139,215,255,.018)}
.hero:after{width:440px;height:440px;right:-190px;top:-245px;background:rgba(46,151,241,.12);filter:blur(20px);z-index:-1}
.hero-content{max-width:760px}
.eyebrow{font-size:10px;letter-spacing:.2em;color:#9bdcff}
.dot{width:8px;height:8px}
.hero h2{font-size:clamp(31px,4.7vw,55px);line-height:1.04;letter-spacing:-.052em;margin:16px 0 13px;font-weight:950}
.hero h2 span{color:var(--gold);text-shadow:0 4px 24px rgba(243,195,109,.14)}
.hero p{font-size:15px;line-height:1.72;color:#c1cee0;max-width:690px}
.hero-chips{gap:8px;margin-top:23px}
.chip{background:rgba(5,15,27,.35);border:1px solid rgba(160,195,232,.18);padding:8px 12px;border-radius:10px;font-size:10px;letter-spacing:.02em;color:#dce9f8}
.hero-sidecard{position:relative;border:1px solid rgba(243,195,109,.23);background:linear-gradient(150deg,rgba(7,19,33,.75),rgba(21,33,48,.78));border-radius:20px;padding:22px;box-shadow:inset 0 1px rgba(255,255,255,.05)}
.hero-sidecard .seal{width:48px;height:48px;border-radius:15px;display:grid;place-items:center;background:linear-gradient(145deg,#e9b95e,#9e6b2c);color:#2b1d09;font-size:22px;font-weight:1000;box-shadow:0 7px 22px rgba(209,153,63,.18);margin-bottom:18px}
.hero-sidecard .side-label{color:var(--gold);font-size:9px;font-weight:950;letter-spacing:.19em;text-transform:uppercase}
.hero-sidecard strong{display:block;font-size:20px;line-height:1.2;margin:7px 0 8px;letter-spacing:-.025em}
.hero-sidecard p{font-size:11px;line-height:1.65;color:#9eafc5;margin:0}
.hero-sidecard .side-divider{height:1px;background:rgba(157,183,218,.15);margin:16px 0}
.hero-sidecard .side-foot{display:flex;align-items:center;gap:8px;font-size:10px;color:#d5dfed;font-weight:800}
.hero-sidecard .side-foot span{width:7px;height:7px;border-radius:50%;background:var(--green);box-shadow:0 0 12px rgba(83,214,160,.65)}
.notice{padding:15px 18px;border-radius:15px;background:rgba(113,78,29,.16);border:1px solid rgba(243,195,109,.22);color:#e7d7ba;font-size:12px;line-height:1.65;margin-bottom:19px}
.notice b{color:#f5d18d}
.notice .symbol{font-size:19px;margin-top:1px}
.stats{gap:13px;margin-bottom:23px}
.stat{position:relative;overflow:hidden;min-height:100px;padding:17px 19px 16px 58px;border-radius:17px;background:linear-gradient(145deg,rgba(20,36,57,.94),rgba(12,23,39,.95));border:1px solid rgba(157,183,218,.14);box-shadow:0 8px 22px rgba(0,0,0,.1)}
.stat:before{position:absolute;left:17px;top:19px;width:29px;height:29px;border-radius:10px;display:grid;place-items:center;background:rgba(67,151,229,.13);border:1px solid rgba(100,177,242,.2);color:#93d4ff;font-size:15px;font-weight:900}
.stat:nth-child(1):before{content:"◎"}.stat:nth-child(2):before{content:"↗"}.stat:nth-child(3):before{content:"◷"}
.stat .label{font-size:9px;letter-spacing:.15em;color:#8fa2bb}
.stat .value{font-size:26px;line-height:1.15;margin-top:7px}
.section-head{margin:28px 0 14px;align-items:center}
.section-head h3{font-size:19px;font-weight:900;letter-spacing:-.035em}
.section-head p{font-size:11px;color:#91a3ba}
.status{font-size:9px;letter-spacing:.13em;padding:8px 12px}
.winner{position:relative;overflow:hidden;grid-template-columns:76px 1fr auto;gap:20px;padding:23px 25px;border-radius:21px;background:linear-gradient(108deg,rgba(45,42,34,.96),rgba(24,32,44,.98) 59%,rgba(15,29,47,.98));border:1px solid rgba(243,195,109,.34);box-shadow:0 16px 36px rgba(0,0,0,.2);margin-bottom:22px}
.winner:after{content:"";position:absolute;width:220px;height:220px;right:10%;top:-160px;border-radius:50%;border:1px solid rgba(243,195,109,.16);box-shadow:0 0 0 28px rgba(243,195,109,.025),0 0 0 56px rgba(243,195,109,.018);pointer-events:none}
.crown{width:66px;height:66px;border-radius:19px;background:linear-gradient(145deg,#f4d78e,#c48c3b);color:#39270b;font-size:30px;box-shadow:0 9px 25px rgba(205,151,66,.2);position:relative;z-index:1}
.winner .kicker{font-size:9px;letter-spacing:.2em;color:#f0ca7f}
.winner h3{font-size:26px;letter-spacing:-.035em;font-weight:900;margin:5px 0 5px;overflow-wrap:anywhere}
.winner p{font-size:11px;color:#aab8c9}
.winner-count{position:relative;z-index:1;min-width:82px}
.winner-count strong{font-size:32px;color:#f3cc7e}
.winner-count span{font-size:9px;letter-spacing:.15em}
.voter-box{position:relative;background:linear-gradient(145deg,rgba(17,33,53,.97),rgba(12,24,40,.97));border:1px solid rgba(92,166,230,.22);border-radius:18px;padding:19px 21px;margin-bottom:17px;box-shadow:0 10px 25px rgba(0,0,0,.1)}
.voter-box:before{content:"01";position:absolute;right:18px;top:15px;color:rgba(146,177,211,.2);font-size:26px;font-weight:950;letter-spacing:-.06em}
.voter-box h4{font-size:15px;font-weight:900;letter-spacing:-.015em}
.voter-box p{font-size:11px;max-width:780px;line-height:1.6}
.fieldrow{gap:10px}
input,select,textarea{background:#091421;border:1px solid rgba(147,177,213,.22);border-radius:10px;padding:12px 13px;font-size:12px}
input:focus,select:focus,textarea:focus{border-color:#6bbfff;box-shadow:0 0 0 3px rgba(75,159,255,.11)}
.help{font-size:10px!important;color:#8295ad!important;line-height:1.5}
.lockbox{border-radius:14px;font-size:12px;line-height:1.55;padding:14px 17px;margin-bottom:17px}
.lockbox .lockicon{font-size:20px}
.grid{grid-template-columns:repeat(3,minmax(0,1fr));gap:15px}
.candidate{min-height:260px;padding:18px;border-radius:18px;background:linear-gradient(155deg,rgba(19,35,56,.97),rgba(11,22,37,.99));border:1px solid rgba(157,183,218,.15);box-shadow:0 9px 25px rgba(0,0,0,.10);transition:transform .2s,border-color .2s,box-shadow .2s}
.candidate:hover{transform:translateY(-3px);border-color:rgba(139,215,255,.42);box-shadow:0 15px 32px rgba(0,0,0,.17)}
.candidate-head{gap:13px;margin:13px 0 12px}
.avatar{width:52px;height:52px;border-radius:16px;background:linear-gradient(145deg,#286db0,#17314f);border:1px solid rgba(139,215,255,.25);font-size:18px;box-shadow:inset 0 1px rgba(255,255,255,.11)}
.candidate h4{font-size:16px;font-weight:900;letter-spacing:-.025em}
.candidate .platform{font-size:9px;letter-spacing:.08em;text-transform:uppercase;color:#89d4ff}
.candidate .bio{font-size:11px;line-height:1.6;color:#a9b8ca;min-height:52px;margin:10px 0 11px}
.candidate a{display:inline-flex;align-items:center;gap:4px;color:#8bd7ff;font-size:10px;margin:0 13px 0 0}
.rank{position:static;display:inline-flex;padding:5px 8px;border-radius:7px;background:rgba(89,147,204,.1);border:1px solid rgba(89,147,204,.16);color:#9bb6d4;font-size:8px;letter-spacing:.13em}
.candidate .vote-line{font-size:10px;margin:15px 0 8px;color:#aabbd0}
.candidate .vote-line strong{font-size:13px}
.progress{height:7px;background:#070f1a;border:1px solid rgba(255,255,255,.06)}
.progress span{background:linear-gradient(90deg,#347fd0,#86d7ff)}
.candidate .btn{margin-top:16px;width:100%;padding:10px 12px}
.empty{padding:40px 22px;background:rgba(12,24,40,.5);border:1px dashed rgba(147,177,213,.24);border-radius:17px;font-size:12px;line-height:1.6}
.rules{gap:14px;margin:27px 0}
.rule{padding:19px;border-radius:17px;background:rgba(14,27,44,.8);border:1px solid rgba(157,183,218,.13)}
.rule h4{font-size:13px;font-weight:900;margin-bottom:8px}
.rule p,.rule ul{font-size:11px;line-height:1.65;color:#a6b6ca}
.rule ul{padding-left:17px}
.rule li{margin:5px 0}
.admin{margin-top:28px;padding:22px;border-radius:22px;background:linear-gradient(145deg,rgba(12,26,44,.98),rgba(8,18,31,.99));border:1px solid rgba(104,181,240,.26);box-shadow:var(--shadow)}
.admin-head{padding-bottom:15px;border-bottom:1px solid rgba(157,183,218,.12);margin-bottom:17px}
.admin-head h3{font-size:20px;font-weight:900}
.admin-head p{font-size:11px}
.admin-card{padding:18px;border-radius:16px;background:rgba(17,32,51,.91);border-color:rgba(157,183,218,.14)}
.admin-card h4{font-size:13px;font-weight:900;letter-spacing:-.01em}
.formgrid{gap:12px}
label{font-size:10px;color:#a7b7ca;letter-spacing:.02em}
textarea{min-height:88px}
.checks{gap:10px;margin:15px 0}
.check{font-size:10px;line-height:1.45}
.admin-item{padding:11px 12px;border-radius:11px;background:#0a1726;border-color:rgba(157,183,218,.13)}
.admin-item strong{font-size:11px}
.admin-item small{font-size:9px}
.admin-item .actions button{font-size:9px;padding:7px 9px}
.admin-tools{gap:8px}
.admin-tools .btn{font-size:10px}
.divider{border-color:rgba(157,183,218,.13)}
.modal-backdrop{background:rgba(2,7,14,.78);backdrop-filter:blur(12px)}
.modal{background:linear-gradient(150deg,#14243a,#0d1929);border:1px solid rgba(139,215,255,.25);border-radius:20px;padding:25px;box-shadow:0 30px 90px rgba(0,0,0,.6)}
.modal h3{font-size:20px;font-weight:900}
.modal p{font-size:11px;line-height:1.6}
.toast{border:1px solid rgba(139,215,255,.2);background:#eaf5ff;color:#0b2136;border-radius:12px;font-size:11px;padding:12px 17px}
footer{margin-top:34px;padding:21px 0 8px;border-top:1px solid rgba(157,183,218,.12);font-size:9px;letter-spacing:.1em;text-transform:uppercase;color:#71859f}
@media(max-width:900px){.hero{grid-template-columns:1fr}.hero-sidecard{display:none}.grid{grid-template-columns:repeat(2,minmax(0,1fr))}.admin-layout{grid-template-columns:1fr}}
@media(max-width:620px){.wrap{padding:14px 13px 25px}.topbar{align-items:flex-start}.top-actions{flex-wrap:wrap;justify-content:flex-end}.top-actions:before{display:none}.brandmark{width:45px;height:45px}.brand h1{font-size:12px}.brand small{font-size:8px;letter-spacing:.14em}.hero{padding:25px 20px;border-radius:22px}.hero h2{font-size:clamp(29px,9vw,42px)}.hero p{font-size:12px}.hero-chips{gap:6px}.chip{font-size:9px;padding:7px 9px}.stats{grid-template-columns:1fr 1fr}.stat:last-child{grid-column:1/-1}.stat{min-height:84px;padding:14px 12px 13px 49px}.stat:before{left:12px;top:16px}.stat .value{font-size:23px}.section-head{align-items:flex-start;flex-direction:column}.winner{grid-template-columns:54px 1fr;gap:12px;padding:17px}.crown{width:50px;height:50px;border-radius:14px;font-size:23px}.winner h3{font-size:20px}.winner-count{grid-column:2;text-align:left}.grid{grid-template-columns:1fr}.candidate{min-height:0}.rules{grid-template-columns:1fr}.fieldrow{flex-direction:column}.fieldrow .btn{width:100%}.formgrid{grid-template-columns:1fr}.full{grid-column:auto}.checks{grid-template-columns:1fr}.admin{padding:14px}.admin-head{align-items:flex-start;flex-direction:column}.admin-item{align-items:flex-start;flex-direction:column}.admin-item .actions{width:100%}.admin-item .actions button{flex:1}.top-actions .btn{padding:9px 10px;font-size:10px}}
@media(prefers-reduced-motion:reduce){*,*:before,*:after{scroll-behavior:auto!important;transition:none!important}}

</style>
</head>
<body>
<div class="wrap">
  <header class="topbar">
    <div class="brand">
      <div class="brandmark">FC</div>
      <div><h1>THE FIRE CITY <span style="color:var(--cyan)">ROLEPLAY</span><small>COMUNIDAD · CONFIANZA · LIDERAZGO</small></h1></div>
    </div>
    <div class="top-actions">
      <button class="btn" id="topResetView" type="button">Votación</button>
      <button class="btn primary" id="openAdmin" type="button">⚙ Panel administrativo</button>
    </div>
  </header>

  <section class="hero">
    <div class="hero-content">
      <div class="eyebrow"><span class="dot"></span> Convocatoria de creadores de contenido</div>
      <h2>ELIGE A QUIENES SERÁN<br><span>PARTE DE LA CONFIANZA</span></h2>
      <p>Votación comunitaria para reconocer a posibles administradores y ayudantes —mano derecha del equipo— que demuestren compromiso, responsabilidad y apoyo real a THE FIRE CITY ROLEPLAY.</p>
      <div class="hero-chips"><span class="chip">♛ Equipo de confianza</span><span class="chip">◉ Creadores activos</span><span class="chip">▣ Participación única</span><span class="chip">◇ Apoyo a la comunidad</span></div>
    </div>
    <aside class="hero-sidecard" aria-label="Información de la convocatoria">
      <div class="seal">FC</div>
      <div class="side-label">The Fire City · Selección</div>
      <strong>Confianza que se demuestra con acciones.</strong>
      <p>Reconocemos a creadores constantes, responsables y comprometidos con el crecimiento de nuestra comunidad.</p>
      <div class="side-divider"></div>
      <div class="side-foot"><span></span> Convocatoria de equipo de confianza</div>
    </aside>
  </section>

  <div class="notice"><div class="symbol">⚠️</div><div><b>Requisito obligatorio:</b> esta convocatoria está dirigida exclusivamente a creadores de contenido activos dentro del servidor. Deben mantener canales activos (TikTok, YouTube, Twitch u otras plataformas), buena reputación, publicaciones o transmisiones recientes y apoyo promocional al servidor. No se aceptarán otros miembros que no cumplan este perfil.</div></div>

  <div class="stats">
    <div class="stat"><div class="label">Participantes</div><div class="value" id="statCandidates">0</div></div>
    <div class="stat"><div class="label">Votos registrados</div><div class="value" id="statVotes">0</div></div>
    <div class="stat"><div class="label">Estado de votación</div><div class="value" id="statStatus" style="font-size:19px;color:var(--green)">ABIERTA</div></div>
  </div>

  <div class="section-head">
    <div><h3>🏆 Líder actual de la votación</h3><p id="leaderSub">El conteo se actualiza con cada voto registrado.</p></div>
    <span class="status" id="publicStatus">Votación abierta</span>
  </div>
  <section class="winner" id="winnerCard" aria-live="polite">
    <div class="crown">♛</div><div><div class="kicker">Aún no hay resultados</div><h3>Esperando el primer voto</h3><p>El participante con más votos aparecerá aquí.</p></div><div class="winner-count"><strong>0</strong><span>Votos</span></div>
  </section>

  <section class="voter-box" id="voterGate">
    <h4>🔐 Identifícate para participar</h4>
    <p>Introduce tu ID de Discord. Se utiliza como referencia para detectar si ese identificador ya votó en los datos guardados en este navegador.</p>
    <form class="fieldrow" id="identifyForm">
      <input id="discordId" autocomplete="off" maxlength="64" placeholder="Tu ID de Discord (ej. 123456789012345678)" required>
      <button class="btn primary" type="submit">Continuar a votar</button>
    </form>
    <p class="help">No introduzcas contraseñas. Este formulario no inicia sesión en Discord ni verifica la identidad del titular del ID.</p>
  </section>
  <div class="lockbox hidden" id="alreadyVoted"><div class="lockicon">🔒</div><div><strong>Tu voto ya fue registrado.</strong><br><span style="font-size:12px">Tu participación está bloqueada en este navegador. La verificación de identidad entre dispositivos requiere conexión con el servidor de votación.</span></div></div>
  <div class="lockbox hidden" id="voteIdentity"><div class="lockicon">🗳️</div><div><strong id="identityText">Identificación lista.</strong><br><span style="font-size:12px">Selecciona un solo participante. Después de confirmar, tu voto quedará bloqueado.</span></div></div>

  <div class="section-head">
    <div><h3>Comparativa de participantes</h3><p>Consulta su perfil y elige a una sola persona.</p></div>
    <span style="color:var(--muted);font-size:11px" id="candidateCountLabel">0 candidatos</span>
  </div>
  <section class="grid" id="candidateGrid"><div class="empty">Todavía no hay participantes publicados. La administración podrá agregarlos desde el panel administrativo.</div></section>

  <section class="rules">
    <div class="rule"><h4>✅ Criterios de elegibilidad</h4><ul><li>Ser creador de contenido activo y reconocido dentro del servidor.</li><li>Tener canal público y actividad reciente en TikTok, YouTube, Twitch u otra plataforma.</li><li>Mantener buena reputación y comportamiento responsable.</li><li>Realizar publicidad o contenido activo que apoye al servidor.</li><li>Demostrar disponibilidad, compromiso y voluntad de ayudar.</li></ul></div>
    <div class="rule"><h4>🛡️ Sobre el cargo</h4><p>La votación es una herramienta de opinión comunitaria. El resultado ayuda a identificar candidatos, pero no concede automáticamente permisos administrativos. La dirección del servidor revisará la confianza, madurez, actividad y referencias antes de nombrar a cualquier administrador o ayudante.</p></div>
  </section>

  <section class="admin hidden" id="adminPanel">
    <div class="admin-head"><div><h3>⚙ Panel administrativo</h3><p>Gestiona participantes, requisitos y estado de la elección.</p></div><button class="btn danger" id="logoutAdmin" type="button">Cerrar panel</button></div>
    <div class="admin-layout">
      <div class="admin-card">
        <h4 id="candidateFormTitle">➕ Agregar participante</h4>
        <form id="candidateForm">
          <input type="hidden" id="editingId">
          <div class="formgrid">
            <div class="full"><label for="candidateName">Nombre o nombre público *</label><input id="candidateName" maxlength="70" required placeholder="Ej. Nombre del creador"></div>
            <div><label for="candidatePlatform">Plataforma principal *</label><select id="candidatePlatform" required><option value="TikTok">TikTok</option><option value="YouTube">YouTube</option><option value="Twitch">Twitch</option><option value="Facebook">Facebook</option><option value="Kick">Kick</option><option value="Otra">Otra</option></select></div>
            <div><label for="candidateChannel">Enlace del canal *</label><input id="candidateChannel" type="url" required placeholder="https://..."></div>
            <div class="full"><label for="candidatePromo">Enlace de contenido/publicidad del servidor</label><input id="candidatePromo" type="url" placeholder="https://..."></div>
            <div class="full"><label for="candidateBio">Descripción y actividad</label><textarea id="candidateBio" maxlength="260" placeholder="Actividad reciente, transmisiones, apoyo a la comunidad..."></textarea></div>
          </div>
          <div class="checks">
            <label class="check"><input type="checkbox" id="checkCreator"> Es creador de contenido activo en el servidor.</label>
            <label class="check"><input type="checkbox" id="checkReputation"> Tiene buena reputación y conducta.</label>
            <label class="check"><input type="checkbox" id="checkPromo"> Mantiene publicidad/contenido activo del servidor.</label>
            <label class="check"><input type="checkbox" id="checkSupport"> Ha demostrado apoyo y disponibilidad.</label>
          </div>
          <p class="help">Para publicar un candidato, la administración debe verificar y marcar los cuatro requisitos.</p>
          <div class="fieldrow"><button class="btn primary" type="submit" id="saveCandidate">Guardar participante</button><button class="btn hidden" type="button" id="cancelEdit">Cancelar edición</button></div>
        </form>
      </div>
      <div class="admin-card">
        <h4>📋 Participantes registrados</h4>
        <div class="admin-list" id="adminCandidateList"><div class="empty">No hay participantes registrados.</div></div>
        <hr class="divider">
        <h4>🗳️ Control de la elección</h4>
        <div class="fieldrow"><button class="btn gold" id="toggleElection" type="button">Cerrar votación</button><button class="btn" id="exportData" type="button">Exportar respaldo</button></div>
        <div class="admin-tools"><button class="btn danger" id="resetVotes" type="button">Reiniciar votos</button><button class="btn" id="importBtn" type="button">Importar respaldo</button><input class="hidden" type="file" id="importFile" accept="application/json"></div>
        <hr class="divider">
        <h4>🔐 Seguridad del panel</h4>
        <p class="help">La contraseña no está escrita en este HTML. El acceso se comprueba mediante un verificador PBKDF2-SHA-256 con salt e iteraciones; el archivo contiene el verificador, no la contraseña. Para cambiar la contraseña de esta versión, genera un nuevo verificador y sustituye los valores de seguridad del script.</p>
      </div>
    </div>
    <div class="notice" style="margin:15px 0 0"><div class="symbol">ℹ️</div><div><b>Modo de demostración local:</b> los participantes, votos y ajustes se guardan en este navegador. Exporta respaldos con frecuencia. Para una elección oficial, con votos compartidos y una sola participación real por cuenta, conecta la página a un servidor con autenticación de Discord y base de datos.</div></div>
  </section>

  <footer>THE FIRE CITY ROLEPLAY · ELECCIÓN DE EQUIPO DE CONFIANZA · La votación es consultiva y no equivale a un nombramiento administrativo.</footer>
</div>

<div class="modal-backdrop hidden" id="adminLoginModal" role="dialog" aria-modal="true" aria-labelledby="loginTitle">
  <div class="modal"><h3 id="loginTitle">Acceso administrativo</h3><p>Introduce tu contraseña privada para gestionar los participantes y la elección.</p><form id="loginForm"><label for="adminPassword">Clave administrativa</label><input id="adminPassword" type="password" autocomplete="current-password" required><div class="modal-actions"><button class="btn" type="button" id="cancelLogin">Cancelar</button><button class="btn primary" type="submit" id="adminLoginButton">Entrar</button></div></form></div>
</div>
<div class="modal-backdrop hidden" id="confirmVoteModal" role="dialog" aria-modal="true" aria-labelledby="confirmVoteTitle">
  <div class="modal"><h3 id="confirmVoteTitle">Confirmar tu voto</h3><p id="confirmVoteText">¿Confirmas tu elección? Después de confirmar no podrás cambiar tu voto.</p><div class="modal-actions"><button class="btn" type="button" id="cancelVote">Volver</button><button class="btn primary" type="button" id="confirmVote">Confirmar voto</button></div></div>
</div>
<div class="toast" id="toast" role="status" aria-live="polite"></div>

<script>
(()=>{
  'use strict';
  const KEY='tfc_roleplay_voting_v1';
  // Verificador PBKDF2-SHA-256. La contraseña en texto nunca se incluye en el archivo.
  const ADMIN_SALT_HEX='ffdc87b41dd0a2e3d7cde54b9faae023';
  const ADMIN_HASH_HEX='6cb854e54afae2cc6e7875b982ec309debc9575e6e0fee164aff9010d4a75064';
  const ADMIN_ITERATIONS=600000;
  const $=id=>document.getElementById(id);
  const uid=()=>('c_'+Date.now().toString(36)+'_'+Math.random().toString(36).slice(2,8));
  const cleanId=v=>String(v||'').trim().replace(/\s+/g,'').toLowerCase();
  const safeUrl=value=>{try{const u=new URL(value);return ['http:','https:'].includes(u.protocol)?u.href:''}catch{return ''}};
  const defaults=()=>({version:2,electionOpen:true,candidates:[],ballots:{},browserHasVoted:false,currentVoterId:''});
  let state=loadState(),pendingCandidate=null,adminUnlocked=false;
  function loadState(){try{const raw=localStorage.getItem(KEY);if(!raw)return defaults();const x=JSON.parse(raw)||{};delete x.adminPin;return {...defaults(),...x,version:2,candidates:Array.isArray(x.candidates)?x.candidates:[],ballots:x.ballots&&typeof x.ballots==='object'?x.ballots:{}}}catch(e){return defaults()}}
  function hexToBytes(hex){const out=new Uint8Array(hex.length/2);for(let i=0;i<out.length;i++)out[i]=parseInt(hex.slice(i*2,i*2+2),16);return out}
  async function verifyAdminPassword(password){
    if(!window.crypto?.subtle)throw new Error('Web Crypto no está disponible. Abre la página con un navegador moderno en HTTPS o desde un archivo local.');
    const material=await crypto.subtle.importKey('raw',new TextEncoder().encode(password),'PBKDF2',false,['deriveBits']);
    const bits=await crypto.subtle.deriveBits({name:'PBKDF2',salt:hexToBytes(ADMIN_SALT_HEX),iterations:ADMIN_ITERATIONS,hash:'SHA-256'},material,256);
    const actual=new Uint8Array(bits),expected=hexToBytes(ADMIN_HASH_HEX);let diff=actual.length^expected.length;
    for(let i=0;i<actual.length;i++)diff|=actual[i]^expected[i];
    return diff===0;
  }
  function save(){localStorage.setItem(KEY,JSON.stringify(state));render()}
  function toast(msg){const el=$('toast');el.textContent=msg;el.classList.add('show');clearTimeout(toast.timer);toast.timer=setTimeout(()=>el.classList.remove('show'),2800)}
  function voteCounts(){const out={};state.candidates.forEach(c=>out[c.id]=0);Object.values(state.ballots).forEach(id=>{if(Object.prototype.hasOwnProperty.call(out,id))out[id]++});return out}
  function totalVotes(){return Object.keys(state.ballots).length}
  function esc(s){return String(s??'').replace(/[&<>"']/g,ch=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[ch]))}
  function initials(name){return String(name||'?').trim().split(/\s+/).slice(0,2).map(x=>x[0]||'').join('').toUpperCase()||'?'}
  function currentCandidate(id){return state.candidates.find(c=>c.id===id)}
  function render(){
    const counts=voteCounts(),total=totalVotes(),ordered=[...state.candidates].sort((a,b)=>(counts[b.id]||0)-(counts[a.id]||0)||a.name.localeCompare(b.name,'es'));
    $('statCandidates').textContent=state.candidates.length;$('statVotes').textContent=total;
    $('statStatus').textContent=state.electionOpen?'ABIERTA':'CERRADA';$('statStatus').style.color=state.electionOpen?'var(--green)':'var(--red)';
    $('publicStatus').textContent=state.electionOpen?'Votación abierta':'Votación cerrada';$('publicStatus').classList.toggle('closed',!state.electionOpen);
    $('leaderSub').textContent=state.electionOpen?'Líder actual; el resultado no es definitivo hasta cerrar la elección.':'Resultado de la elección cerrada.';
    const winner=$('winnerCard');
    if(!ordered.length||total===0){winner.innerHTML='<div class="crown">♛</div><div><div class="kicker">Aún no hay resultados</div><h3>Esperando el primer voto</h3><p>Los participantes aparecerán aquí cuando la administración los registre y reciban votos.</p></div><div class="winner-count"><strong>0</strong><span>Votos</span></div>'}
    else{
      const max=counts[ordered[0].id]||0,leaders=ordered.filter(c=>(counts[c.id]||0)===max);
      if(leaders.length>1){winner.innerHTML=`<div class="crown">⚖</div><div><div class="kicker">${state.electionOpen?'Empate actual':'Elección empatada'}</div><h3>${leaders.map(c=>esc(c.name)).join(' · ')}</h3><p>${state.electionOpen?'Hay varios participantes compartiendo el primer lugar.':'La elección terminó con empate; la administración deberá definir el procedimiento.'}</p></div><div class="winner-count"><strong>${max}</strong><span>Votos cada uno</span></div>`}
      else{const c=ordered[0];winner.innerHTML=`<div class="crown">♛</div><div><div class="kicker">${state.electionOpen?'Líder actual':'Ganador de la votación'}</div><h3>${esc(c.name)}</h3><p>${esc(c.platform)} · ${state.electionOpen?'Resultado provisional':'Resultado final registrado'}</p></div><div class="winner-count"><strong>${counts[c.id]||0}</strong><span>Votos</span></div>`}
    }
    $('candidateCountLabel').textContent=`${state.candidates.length} participante${state.candidates.length===1?'':'s'}`;
    const grid=$('candidateGrid');
    if(!ordered.length){grid.innerHTML='<div class="empty">Todavía no hay participantes publicados. La administración podrá agregarlos desde el panel administrativo.</div>'}
    else{grid.innerHTML=ordered.map((c,i)=>{const n=counts[c.id]||0,pct=total?Math.round(n/total*100):0,locked=state.browserHasVoted||!state.electionOpen||!state.currentVoterId;
      return `<article class="candidate"><span class="rank">POSICIÓN #${i+1}</span><div class="candidate-head"><div class="avatar">${esc(initials(c.name))}</div><div style="min-width:0"><h4>${esc(c.name)}</h4><div class="platform">✓ PERFIL REVISADO · ${esc(c.platform)}</div></div></div><div class="bio">${esc(c.bio||'Creador de contenido propuesto para formar parte del equipo de confianza.')}</div><div class="candidate-links"><a href="${esc(c.channelUrl)}" target="_blank" rel="noopener noreferrer">Ver canal ↗</a>${c.promoUrl?`<a href="${esc(c.promoUrl)}" target="_blank" rel="noopener noreferrer">Ver contenido ↗</a>`:''}</div><div class="vote-line"><span>Apoyo de la comunidad</span><strong>${n} <span style="font-size:10px;color:var(--muted)">(${pct}%)</span></strong></div><div class="progress"><span style="width:${pct}%"></span></div><button class="btn ${locked?'':'primary'}" data-vote="${esc(c.id)}" ${locked?'disabled':''}>${state.browserHasVoted?'Voto registrado':!state.electionOpen?'Votación cerrada':!state.currentVoterId?'Identifícate para votar':'Votar por '+esc(c.name)}</button></article>`
    }).join('')}
    $('voterGate').classList.toggle('hidden',!!state.currentVoterId||state.browserHasVoted);
    $('alreadyVoted').classList.toggle('hidden',!state.browserHasVoted);
    $('voteIdentity').classList.toggle('hidden',!state.currentVoterId||state.browserHasVoted);
    if(state.currentVoterId&&!state.browserHasVoted)$('identityText').textContent='Identificador listo: '+state.currentVoterId+'.';
    $('discordId').value='';
    $('toggleElection').textContent=state.electionOpen?'Cerrar votación':'Abrir votación';$('toggleElection').classList.toggle('danger',state.electionOpen);
    renderAdminList(counts);
  }
  function renderAdminList(counts){const box=$('adminCandidateList');if(!box)return;if(!state.candidates.length){box.innerHTML='<div class="empty">No hay participantes registrados.</div>';return}
    box.innerHTML=state.candidates.map(c=>`<div class="admin-item"><div style="min-width:0"><strong>${esc(c.name)}</strong><small>${esc(c.platform)} · ${counts[c.id]||0} votos</small></div><div class="actions"><button class="btn" data-edit="${esc(c.id)}">Editar</button><button class="btn danger" data-delete="${esc(c.id)}">Eliminar</button></div></div>`).join('');
  }
  function resetCandidateForm(){ $('candidateForm').reset();$('editingId').value='';$('candidateFormTitle').textContent='➕ Agregar participante';$('saveCandidate').textContent='Guardar participante';$('cancelEdit').classList.add('hidden') }
  function identify(id){const norm=cleanId(id);if(norm.length<4||norm.length>64){toast('Introduce un identificador válido de al menos 4 caracteres.');return false}if(state.ballots[norm]){toast('Este identificador ya tiene un voto registrado.');state.browserHasVoted=true;state.currentVoterId='';save();return false}if(state.browserHasVoted){toast('Este navegador ya registró un voto.');return false}state.currentVoterId=norm;save();return true}
  function askVote(id){if(!state.electionOpen){toast('La votación está cerrada.');return}if(state.browserHasVoted){toast('Ya registraste tu voto y no puedes cambiarlo.');return}if(!state.currentVoterId){toast('Primero identifícate con tu ID de Discord.');$('discordId').focus();return}const c=currentCandidate(id);if(!c)return;pendingCandidate=id;$('confirmVoteText').textContent=`Vas a votar por ${c.name}. Esta elección no permite cambiar ni repetir el voto. ¿Confirmas?`;$('confirmVoteModal').classList.remove('hidden')}
  function castVote(){if(!pendingCandidate||!state.currentVoterId)return;const norm=cleanId(state.currentVoterId);if(state.ballots[norm]){state.browserHasVoted=true;state.currentVoterId='';save();$('confirmVoteModal').classList.add('hidden');toast('Este identificador ya había votado.');return}state.ballots[norm]=pendingCandidate;state.browserHasVoted=true;state.currentVoterId='';pendingCandidate=null;$('confirmVoteModal').classList.add('hidden');save();toast('¡Tu voto quedó registrado y bloqueado!')}
  function openAdmin(){if(adminUnlocked){$('adminPanel').classList.toggle('hidden');return}$('adminLoginModal').classList.remove('hidden');$('adminPassword').focus()}
  $('openAdmin').addEventListener('click',openAdmin);$('cancelLogin').addEventListener('click',()=>$('adminLoginModal').classList.add('hidden'));
  $('loginForm').addEventListener('submit',async e=>{
    e.preventDefault();const btn=$('adminLoginButton'),password=$('adminPassword').value;btn.disabled=true;btn.textContent='Verificando…';
    try{
      if(await verifyAdminPassword(password)){adminUnlocked=true;$('adminLoginModal').classList.add('hidden');$('adminPanel').classList.remove('hidden');$('adminPassword').value='';toast('Panel administrativo desbloqueado.');}
      else toast('Clave incorrecta.');
    }catch(err){toast(err.message||'No se pudo verificar la contraseña.');}
    finally{btn.disabled=false;btn.textContent='Entrar';}
  });
  $('logoutAdmin').addEventListener('click',()=>{adminUnlocked=false;$('adminPanel').classList.add('hidden');resetCandidateForm()});
  $('topResetView').addEventListener('click',()=>{$('adminPanel').classList.add('hidden');window.scrollTo({top:0,behavior:'smooth'})});
  $('identifyForm').addEventListener('submit',e=>{e.preventDefault();identify($('discordId').value)});
  $('candidateGrid').addEventListener('click',e=>{const b=e.target.closest('[data-vote]');if(b)askVote(b.dataset.vote)});
  $('cancelVote').addEventListener('click',()=>{$('confirmVoteModal').classList.add('hidden');pendingCandidate=null});$('confirmVote').addEventListener('click',castVote);
  $('candidateForm').addEventListener('submit',e=>{e.preventDefault();const name=$('candidateName').value.trim(),channel=safeUrl($('candidateChannel').value),promo=$('candidatePromo').value.trim()?safeUrl($('candidatePromo').value):'',checks={creator:$('checkCreator').checked,reputation:$('checkReputation').checked,promo:$('checkPromo').checked,support:$('checkSupport').checked};
    if(!name||!channel){toast('Completa el nombre y un enlace válido del canal.');return}if(!Object.values(checks).every(Boolean)){toast('Debes verificar los cuatro requisitos antes de publicar.');return}
    const editId=$('editingId').value,existing=editId?currentCandidate(editId):null;const candidate={id:editId||uid(),name,platform:$('candidatePlatform').value,channelUrl:channel,promoUrl:promo,bio:$('candidateBio').value.trim(),checks};if(existing)state.candidates=state.candidates.map(c=>c.id===editId?candidate:c);else state.candidates.push(candidate);save();resetCandidateForm();toast(existing?'Participante actualizado.':'Participante agregado y publicado.')
  });
  $('cancelEdit').addEventListener('click',resetCandidateForm);
  $('adminCandidateList').addEventListener('click',e=>{const edit=e.target.closest('[data-edit]'),del=e.target.closest('[data-delete]');if(edit){const c=currentCandidate(edit.dataset.edit);if(!c)return;$('editingId').value=c.id;$('candidateName').value=c.name;$('candidatePlatform').value=c.platform;$('candidateChannel').value=c.channelUrl;$('candidatePromo').value=c.promoUrl||'';$('candidateBio').value=c.bio||'';$('checkCreator').checked=!!c.checks?.creator;$('checkReputation').checked=!!c.checks?.reputation;$('checkPromo').checked=!!c.checks?.promo;$('checkSupport').checked=!!c.checks?.support;$('candidateFormTitle').textContent='✏️ Editar participante';$('saveCandidate').textContent='Guardar cambios';$('cancelEdit').classList.remove('hidden');$('candidateName').focus()}else if(del){const c=currentCandidate(del.dataset.delete);if(!c)return;const n=voteCounts()[c.id]||0;if(n>0){toast('No puedes eliminar un participante que ya recibió votos. Cierra la elección o reiníciala primero.');return}if(confirm(`¿Eliminar a ${c.name}?`)){state.candidates=state.candidates.filter(x=>x.id!==c.id);save();toast('Participante eliminado.')}}});
  $('toggleElection').addEventListener('click',()=>{state.electionOpen=!state.electionOpen;save();toast(state.electionOpen?'La votación está abierta.':'La votación quedó cerrada.')});
  $('resetVotes').addEventListener('click',()=>{if(!confirm('Esto eliminará todos los votos y los bloqueos locales de votantes. ¿Continuar?'))return;state.ballots={};state.browserHasVoted=false;state.currentVoterId='';save();toast('Votos reiniciados. La elección conserva sus participantes.')});
  $('exportData').addEventListener('click',()=>{const blob=new Blob([JSON.stringify(state,null,2)],{type:'application/json'}),url=URL.createObjectURL(blob),a=document.createElement('a');a.href=url;a.download='the-fire-city-votacion-respaldo.json';a.click();URL.revokeObjectURL(url);toast('Respaldo descargado.')});
  $('importBtn').addEventListener('click',()=>$('importFile').click());$('importFile').addEventListener('change',async e=>{const f=e.target.files?.[0];if(!f)return;try{const parsed=JSON.parse(await f.text());if(!parsed||!Array.isArray(parsed.candidates)||typeof parsed.ballots!=='object')throw new Error('Formato inválido');if(!confirm('Importar reemplazará la votación actual en este navegador. ¿Continuar?'))return;state={...defaults(),...parsed};save();toast('Respaldo importado correctamente.')}catch(err){toast('No se pudo importar: archivo inválido.')}finally{e.target.value=''}});
  window.addEventListener('storage',e=>{if(e.key===KEY){state=loadState();render()}});
  render();
})();
</script>
</body>
</html>
