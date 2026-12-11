// Partner with BU page: markup + styles. Behaviour (the "Describe your challenge" form) lives in partner.client.js.
const CSS = `
.pt{font-family:'Crimson Text',Georgia,serif}
.pt-jump{margin:0;padding:0 0 0 24px;list-style:none;border-left:3px solid #EAAA00;display:flex;flex-direction:column}
.pt-jump-h{margin:0 0 8px;font:600 14px Figtree,Calibri,sans-serif;letter-spacing:.075em;text-transform:uppercase;color:#FDBF42}
.pt-jump a{font-family:Figtree,Calibri,sans-serif;display:inline-flex;align-items:center;min-height:44px;color:#FFFFFF;font-size:18px;text-underline-offset:4px}
.pt-jump a:hover{color:#FDBF42}
.pt-btn{display:inline-flex;align-items:center;min-height:48px;padding:0 28px;background:#EAAA00;color:#003057;font:600 15px Figtree,Calibri,sans-serif;letter-spacing:.075em;text-transform:uppercase;text-decoration:none;border:0;cursor:pointer}
.pt-btn:hover{background:#FDBF42;color:#003057}
.pt-btn-navy{background:#003057;color:#FFFFFF}.pt-btn-navy:hover{background:#004577;color:#FFFFFF}
.pt-btn-line{background:#FFFFFF;color:#003057;border:1.5px solid #003057}.pt-btn-line:hover{background:#ECECEC;color:#003057}
.pt-h2{margin:0 0 16px;font:300 32px/1.1 Figtree,Calibri,sans-serif;color:#003057;letter-spacing:-.005em}
.pt-lead{margin:0 0 36px;font-size:21px;line-height:1.45;max-width:60ch}
.pt-help{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,280px),1fr));gap:8px 40px}
.pt-help li{border-top:3px solid #003057;padding-top:20px;display:flex;flex-direction:column;gap:12px}
.pt-help h3{margin:0;font:400 24px/1.2 Figtree,Calibri,sans-serif;color:#003057}
.pt-help p{margin:0;font-size:19px;line-height:1.5}
.pt-links{display:flex;flex-wrap:wrap;gap:0 20px;margin-top:auto}
.pt-links a,.pt-inline{display:inline-flex;align-items:center;min-height:44px;font:500 16px Figtree,Calibri,sans-serif}
.pt-steps{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,230px),1fr));gap:28px 40px;counter-reset:s}
.pt-steps li{display:flex;flex-direction:column;gap:6px}
.pt-steps .n{font:300 56px/1 Figtree,Calibri,sans-serif}
.pt-steps .n{display:block}.pt-steps h3{margin:0;font:500 21px/1.25 Figtree,Calibri,sans-serif}
.pt-steps p{margin:0;font-size:19px;line-height:1.45}
.pt-form-wrap{display:flex;flex-wrap:wrap;gap:40px 72px;align-items:flex-start}
.pt-side{flex:1 1 280px;min-width:0;display:flex;flex-direction:column;gap:20px}
.pt-formcol{flex:2 1 460px;min-width:0;max-width:680px}
.pt-form{display:flex;flex-direction:column;gap:24px}
.pt-field{display:flex;flex-direction:column;gap:6px}
.pt-field label,.pt-field legend{font:600 16px/1.35 Figtree,Calibri,sans-serif;color:#003057;padding:0}
.pt-req{font-weight:400;color:#5C5C5C}
.pt-hint{margin:0;font-family:Figtree,Calibri,sans-serif;font-size:15px;line-height:1.4;color:#5C5C5C}
.pt-field input[type=text],.pt-field input[type=email],.pt-field select,.pt-field textarea{width:100%;font:16px/1.4 Figtree,Calibri,sans-serif;color:#404040;background:#FFFFFF;border:1px solid #8A8A8A;padding:11px 14px;min-height:48px;border-radius:0}
.pt-field textarea{min-height:150px;resize:vertical}
.pt-field select{appearance:auto}
.pt-field input:focus-visible,.pt-field select:focus-visible,.pt-field textarea:focus-visible{outline:3px solid #005283;outline-offset:2px}
.pt-field[data-bad] input,.pt-field[data-bad] select,.pt-field[data-bad] textarea{border:2px solid #A8071A}
.pt-err{margin:0;font:600 15px/1.4 Figtree,Calibri,sans-serif;color:#A8071A}
.pt-fs{border:0;margin:0;padding:0;min-width:0}
.pt-checks{display:flex;flex-direction:column;margin-top:4px}
.pt-check{display:flex;align-items:center;gap:12px;min-height:44px;cursor:pointer;font:16px/1.3 Figtree,Calibri,sans-serif;color:#404040}
.pt-check input{flex:0 0 auto;width:22px;height:22px;margin:0;accent-color:#003057;cursor:pointer}
.pt-summary{border:2px solid #A8071A;background:#FFFFFF;padding:16px 20px;margin-bottom:24px}
.pt-summary:focus{outline:3px solid #005283;outline-offset:2px}
.pt-summary h3{margin:0 0 8px;font:600 18px Figtree,Calibri,sans-serif;color:#A8071A}
.pt-summary ul{margin:0;padding:0 0 0 20px}
.pt-summary a{display:inline-flex;align-items:center;min-height:44px;font:500 16px Figtree,Calibri,sans-serif;color:#A8071A}
.pt-actions{display:flex;flex-wrap:wrap;align-items:center;gap:12px 24px}
.pt-note-proto{margin:0;font-family:Figtree,Calibri,sans-serif;font-size:15px;line-height:1.4;color:#404040;max-width:44ch}
.pt-done{border-top:6px solid #EAAA00;background:#F5F5F5;padding:28px 28px 32px}
.pt-done:focus{outline:none}
.pt-done h3{margin:0 0 12px;font:300 30px/1.15 Figtree,Calibri,sans-serif;color:#003057}
.pt-done h3:focus{outline:none}
.pt-done p{margin:0 0 20px;font-size:20px;line-height:1.5;max-width:56ch}
.pt-done .pt-actions{margin-top:8px}
.tbc{background:#F5F5F5;border:1px dashed #6B6B6B;padding:14px 16px;font:16px/1.45 Figtree,Calibri,sans-serif;color:#404040}
.tbc b{display:block;margin-bottom:2px;font-weight:600;color:#003057}
.pt-fund{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,280px),1fr));gap:24px}
.pt-fund li{background:#FFFFFF;border-top:3px solid #EAAA00;padding:22px 24px 12px;display:flex;flex-direction:column;gap:10px}
.pt-fund h3{margin:0;font:500 22px/1.25 Figtree,Calibri,sans-serif;color:#003057}
.pt-fund p{margin:0;font-size:19px;line-height:1.5}
.pt-fund a{margin-top:auto;display:inline-flex;align-items:center;min-height:44px;font:500 16px Figtree,Calibri,sans-serif}
.pt-cfi{margin:36px 0 0;max-width:64ch;font-size:19px;line-height:1.5}
.pt-ext{vertical-align:-1px;margin-left:6px}
.pt-awaiting{max-width:560px;font-family:Figtree,Calibri,sans-serif;background:#F5F5F5;padding:20px 24px}
.pt-awaiting h2{margin:0 0 8px;font-weight:500;font-size:16px;color:#003057}
.pt-awaiting ul{margin:0;padding:0 0 0 18px;font-size:14px;line-height:1.5;color:#404040;display:flex;flex-direction:column;gap:4px}
.pt-awaiting p{margin:10px 0 0;font-size:13px;color:#5C5C5C}
@media (max-width:640px){
.pt-h2{font-size:28px}
.pt-lead{font-size:19px}
.pt-done{padding:22px 20px 26px}
.pt-done h3{font-size:26px}
.pt-formcol .pt-btn{width:100%;justify-content:center}
}
`;
const ext = '<svg class="pt-ext" width="12" height="12" viewBox="0 0 12 12" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 2h6v6M10 2 3 9"/></svg>';
const out = (href, text, label) => `<a href="${href}" target="_blank" rel="noopener noreferrer">${text}<span class="sr"> (${label || 'opens in a new tab'})</span>${ext}</a>`;
const H2 = 'class="h2 pt-h2"';
const H = (id, t) => `<h2 id="${id}" ${H2}>${t}</h2>`;

function page(frame) {
  const field = (id, label, extra, control, hint) => `<div class="pt-field" data-for="${id}"><label for="${id}">${label}${extra ? ` <span class="pt-req">${extra}</span>` : ''}</label>${hint ? `<p class="pt-hint" id="h-${id}">${hint}</p>` : ''}${control}<p class="pt-err" id="e-${id}" hidden></p></div>`;
  const html = frame(`
<section class="on-navy pt" style="background:#003057;color:#FFFFFF">
<div class="wrap hero-pad" style="max-width:1200px;margin:0 auto;padding:64px 32px 72px;display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,420px),1fr));gap:40px 64px;align-items:end">
<div style="display:flex;flex-direction:column;gap:22px">
<h1 class="h1" style="margin:0;font-family:Figtree,Calibri,sans-serif;font-weight:300;font-size:60px;line-height:1.05;letter-spacing:-0.005em">Partner with BU</h1>
<p class="lead" style="margin:0;font-size:24px;line-height:1.4;max-width:40ch;color:#E4E9EF">Bring a problem or a question to Brandon University. We will help you find the researcher, lab or student team that can work on it with you.</p>
<div style="display:flex;flex-wrap:wrap;gap:8px 28px;align-items:center"><a class="pt-btn" href="#describe">Describe your challenge</a><a class="pt-inline" href="#how" style="color:#FFFFFF;text-underline-offset:4px">See how it works</a></div>
</div>
<nav aria-labelledby="pt-jump-h"><h2 class="pt-jump-h" id="pt-jump-h">On this page</h2>
<ul class="pt-jump"><li><a href="#help">What BU can help with</a></li><li><a href="#how">How it works</a></li><li><a href="#describe">Describe your challenge</a></li><li><a href="#funding">Funding that can help</a></li></ul></nav>
</div></section>
<div class="bu-braid" aria-hidden="true"></div>
<main class="wrap pt" style="max-width:1200px;margin:0 auto;padding:72px 32px 72px">
<h2 id="help" ${H2}>What BU can help with</h2>
<p class="pt-lead">You do not need to know who to ask. Start with what you are trying to do.</p>
<ul class="pt-help">
<li><h3>Expertise</h3><p>Researchers in fields from biology and geology to education and rural health can advise on a problem, look at the evidence, or run a study with you.</p><div class="pt-links"><a href="#people">Find a researcher</a></div></li>
<li><h3>Equipment and labs</h3><p>Some BU labs take outside work, such as sample analysis, imaging, and audio and video production. Each lab page lists what it offers.</p><div class="pt-links"><a href="#facilities">See facilities</a><a href="#equipment">Search equipment</a></div></li>
<li><h3>Student projects and talent</h3><p>Students can take on real problems through projects and research placements. Tell us what you have in mind and we will look at what fits.</p><div class="pt-links"><a href="#describe">Describe a student project</a></div></li>
</ul>
</main>
<section id="how-sec" class="on-gold" aria-labelledby="how" style="background:#EAAA00;color:#003057">
<div class="wrap pt" style="max-width:1200px;margin:0 auto;padding:64px 32px">
<h2 id="how" ${H2} style="margin-bottom:36px">How it works</h2>
<ol class="pt-steps">
<li><span class="n" aria-hidden="true">1</span><h3>Tell us what you need</h3><p>Describe your challenge in the form below. Plain words are fine.</p></li>
<li><span class="n" aria-hidden="true">2</span><h3>We connect you</h3><p>Research Services finds the right researcher or lab and puts you in touch.</p></li>
<li><span class="n" aria-hidden="true">3</span><h3>Agree the details</h3><p>You and the researcher settle the scope, the costs and any agreements before work starts.</p></li>
<li><span class="n" aria-hidden="true">4</span><h3>Work together</h3><p>The project begins. Outside funding can sometimes cover part of the cost.</p></li>
</ol></div></section>
<section class="wrap pt" aria-labelledby="describe" style="max-width:1200px;margin:0 auto;padding:72px 32px" data-live="1">
<div class="pt-form-wrap">
<div class="pt-side">
<h2 id="describe" ${H2} style="margin:0" tabindex="-1">Describe your challenge</h2>
<p style="margin:0;font-size:20px;line-height:1.5">Tell us what you are trying to solve. A few sentences is enough to start.</p>
<div class="tbc"><b>Prefer to talk first?</b>[Named contact at Research Services &#8212; to confirm]</div>
</div>
<div class="pt-formcol">
<div id="pt-summary" class="pt-summary" tabindex="-1" hidden><h3>There is a problem</h3><ul id="pt-summary-l"></ul></div>
<form id="pt-form" class="pt-form" novalidate aria-labelledby="describe">
<p class="pt-hint" style="font-size:16px">Fields marked required must be filled in.</p>
${field('f-name', 'Your name', '(required)', '<input id="f-name" name="name" type="text" autocomplete="name" aria-describedby="e-f-name" aria-required="true">')}
${field('f-org', 'Organization', '(optional)', '<input id="f-org" name="org" type="text" autocomplete="organization">')}
${field('f-email', 'Email', '(required)', '<input id="f-email" name="email" type="email" autocomplete="email" aria-describedby="e-f-email" aria-required="true">')}
${field('f-what', 'What are you trying to solve?', '(required)', '<textarea id="f-what" name="what" rows="6" aria-describedby="h-f-what e-f-what" aria-required="true"></textarea>', 'Say what the problem is, who it affects and what a good result would look like.')}
<fieldset class="pt-field pt-fs"><legend>What kind of help are you looking for? <span class="pt-req">(optional, choose any)</span></legend>
<div class="pt-checks">${[['expertise', 'Expertise from a researcher'], ['equipment', 'Equipment or lab use'], ['student', 'A student project'], ['unsure', 'Not sure yet']].map(([v, l]) => `<label class="pt-check"><input type="checkbox" name="help" value="${v}">${l}</label>`).join('')}</div></fieldset>
${field('f-when', 'When do you need this?', '(optional)', `<select id="f-when" name="when"><option value="">Choose one</option>${['As soon as possible', 'In the next 3 months', 'In 3 to 6 months', 'Later than 6 months', 'No fixed date'].map(o => `<option>${o}</option>`).join('')}</select>`)}
<div class="pt-actions"><button type="submit" class="pt-btn pt-btn-navy">Send to Research Services</button><p class="pt-note-proto">This is a prototype. Pressing the button does not send or save anything.</p></div>
</form>
<div id="pt-done" class="pt-done" tabindex="-1" hidden>
<h3 id="pt-done-h" tabindex="-1">Thanks. Nothing has been sent.</h3>
<p>This prototype does not send or save anything. On the live site, what you wrote would go to BU Research Services, who would reply to the email address you gave.</p>
<div class="pt-actions"><button type="button" class="pt-btn pt-btn-line" id="pt-edit">Edit my answers</button><button type="button" class="pt-btn pt-btn-line" id="pt-reset">Clear the form</button></div>
</div>
</div>
</div></section>
<section id="funding-sec" style="background:#F5F5F5">
<div class="wrap pt" style="max-width:1200px;margin:0 auto;padding:64px 32px 72px">
<h2 id="funding" ${H2} tabindex="-1">Funding that can help</h2>
<p class="pt-lead" style="margin-bottom:28px">Some Canadian programmes pay part of the cost of working with a university. Each sets its own rules, so check its site or ask us.</p>
<ul class="pt-fund">
<li><h3>Mitacs Accelerate</h3><p>Research internships that pair a company or non-profit with a graduate student or postdoctoral researcher, supervised by a university professor.</p>${out('https://www.mitacs.ca/en/programs/accelerate', 'Mitacs Accelerate', 'Mitacs website, opens in a new tab')}</li>
<li><h3>NSERC Alliance grants</h3><p>Grants for university researchers who carry out research projects with partners in business, government or the not-for-profit sector.</p>${out('https://nserc-crsng.canada.ca/en/funding-opportunity/alliance-society', 'NSERC Alliance', 'NSERC website, opens in a new tab')}</li>
<li><h3>NRC IRAP</h3><p>The National Research Council's Industrial Research Assistance Program gives advice, connections and funding to help small and medium-sized Canadian businesses innovate.</p>${out('https://nrc.canada.ca/en/support-technology-innovation/about-nrc-industrial-research-assistance-program', 'NRC IRAP', 'National Research Council website, opens in a new tab')}</li>
</ul>
<p class="pt-cfi"><b style="font-family:Figtree,Calibri,sans-serif;font-weight:500;color:#003057">Looking for a lab?</b> The Canada Foundation for Innovation's Research Facilities Navigator is a searchable directory of Canadian research facilities that work with industry, universities and government. ${out('https://navigator.innovation.ca/en/', 'Search the Navigator', 'CFI website, opens in a new tab')}</p>
</div></section>
<section class="wrap pt" aria-labelledby="note" style="max-width:1200px;margin:0 auto;padding:56px 32px 64px">
<div class="pt-awaiting"><h2 id="note">To confirm before this page goes live</h2>
<ul><li>The named contact at Research Services, with email and phone</li><li>Where the form goes, who replies, and how quickly</li><li>The four steps, and whether BU charges for coordination</li><li>Which student project options exist</li><li>Funding programme descriptions and links, checked against each official site</li><li>Whether BU labs are listed on the CFI Navigator</li></ul>
<p>Draft from public sources, Dec 11, 2026</p></div></section>`);
  return { css: CSS, html };
}
module.exports = { page };
