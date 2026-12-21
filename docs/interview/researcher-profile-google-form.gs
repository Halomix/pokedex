/**
 * Builds a Google Form: "Researcher profile interview".
 * Questions are copied from the Interview Notes tool (Researcher notes tab).
 *
 * How to use:
 * 1. Go to script.google.com, click New project.
 * 2. Delete what is there, paste this whole file, click Save.
 * 3. Pick buildResearcherProfileForm in the function menu, click Run.
 * 4. Allow access when Google asks. The form links appear in the log.
 * Run it once: each run makes a new form.
 */

// Run buildResearcherProfileForm. Names ending in _ are helpers and are hidden from the Run menu.
var STATUS = ['To contact', 'To schedule', 'Scheduled', 'Interviewed', 'Draft sent', 'Approved', 'Published'];
var AVAIL = ['Contract research or sample analysis', 'Consulting or expert advice', 'Research collaboration or joint grants', 'Student projects or internships', 'Media interviews or public talks'];
var HL = ['Award', 'In the news', 'Paper', 'Grant', 'Performance', 'Media'];

// [label, type, choices or hint]. Types: text, area, choice, checks, date.
var SECTIONS = [
  {t: 'Basics', ask: ['Confirm name, title and department from your prep.', 'How should your name appear? Any title before it (Dr., Prof.), letters after it (PhD, RN, P.Eng.), and pronouns if they want them shown (optional, never assumed).'], f: [
    ['Researcher name', 'text'], ['Prefix (e.g. Dr., Prof.)', 'text'], ['Letters after name (e.g. PhD, RN)', 'text'],
    ['Pronouns (optional, e.g. she/her)', 'text'], ['Title', 'text'], ['Department and faculty', 'text'], ['Email', 'text'],
    ['Faculty or staff', 'choice', ['Faculty', 'Staff', 'Other']], ['Priority', 'choice', ['High', 'Normal', 'Low']],
    ['Suggested by', 'text'], ['Why add them', 'text'], ['Interview date', 'date'], ['Status', 'choice', STATUS],
    ['Interviewer', 'text'], ['Note-taker', 'text']]},
  {t: 'What they do', ask: ['How did you end up doing this work?', 'How would you explain what you do to someone who never went to university?', 'Who benefits? Give an example from the last year.', 'Which 3–6 words should people search to find you?', 'What surprises people about your field?'], f: [
    ['Their words, exactly (best quote)', 'area'], ['Draft one-liner: "I … so that …"', 'area', 'First person, 25 words max'],
    ['Expertise tags, comma-separated (3–6)', 'text'], ['Bio notes: background, teaching, students', 'area']]},
  {t: 'Current work', ask: ['What is the project called and what are you trying to find out or make?', 'Who are you working with?', 'Active or wrapped up? What is next?', 'Is there a photo, or something we can photograph?'], repeat: {n: 3, name: 'Project', f: [
    ['Title', 'text'], ['Summary: what and why, 1–2 sentences', 'area'], ['Partners', 'text'],
    ['Status', 'choice', ['Active', 'Completed', 'Starting soon']], ['Photo idea', 'text']]}},
  {t: 'Spaces and equipment', ask: ['Where does your work mostly happen? Which is your main space?', 'What equipment, instruments or collections do you use?', 'Anything cool missing from our list, scientific or not?', 'Can outsiders use any of it? How, and who do they contact?'], f: [
    ['Primary space', 'text'], ['Other spaces', 'text'], ['Equipment used', 'area'], ['Cool items missing from the catalogue', 'area'],
    ['Outside access: how (service, collaboration, booking, none)', 'text'], ['Access contact', 'text']]},
  {t: 'Working with partners', ask: ['What could a company, agency, school or university hire or ask you to do?', 'What should a good first enquiry tell you?', 'Anything you are not available for right now?'], f: [
    ['Available for', 'checks', AVAIL], ['What a good first enquiry looks like', 'area'], ['Not available for', 'text']]},
  {t: 'Highlights', ask: ['What are you most proud of from the last few years?', 'Is there a link for each?'], repeat: {n: 5, name: 'Highlight', f: [
    ['Type', 'choice', HL], ['What it is', 'text'], ['Link', 'text']]}},
  {t: 'Photos', ask: ['Can we take a headshot today or book one?', 'Where could we photograph you at work?'], f: [
    ['Headshot', 'choice', ['Has a recent headshot', 'Book a Comms session', 'Taken at interview']], ['"In action" photo ideas', 'area']]},
  {t: 'Closing and approval', ask: ['Anything we did not ask that a partner should know?', 'Anything you do not want on your profile?', 'Explain: draft within one week, nothing published until approved.'], f: [
    ['Anything else they want partners to know', 'area'], ['Off the record / do not publish', 'area'], ['Follow-ups we owe them', 'area'],
    ['Draft sent on', 'date'], ['Approved on', 'date']]}
];

function addField_(form, label, type, extra) {
  var item;
  if (type === 'area') item = form.addParagraphTextItem();
  else if (type === 'date') item = form.addDateItem();
  else if (type === 'choice') item = form.addMultipleChoiceItem().setChoiceValues(extra);
  else if (type === 'checks') item = form.addCheckboxItem().setChoiceValues(extra);
  else item = form.addTextItem();
  item.setTitle(label);
  if (typeof extra === 'string') item.setHelpText(extra);
}

function buildResearcherProfileForm() {
  var form = FormApp.create('Researcher profile interview');
  form.setDescription('Interview notes for one researcher profile. Each section lists the questions to ask; type the answers below them. Every question is optional.');
  form.setProgressBar(true);
  SECTIONS.forEach(function (s, i) {
    var help = s.ask.map(function (a) { return '▸ ' + a; }).join('\n');
    if (i === 0) form.addSectionHeaderItem().setTitle(s.t).setHelpText(help);
    else form.addPageBreakItem().setTitle(s.t).setHelpText(help);
    if (s.f) s.f.forEach(function (f) { addField_(form, f[0], f[1], f[2]); });
    if (s.repeat) {
      for (var n = 1; n <= s.repeat.n; n++) {
        form.addSectionHeaderItem().setTitle(s.repeat.name + ' ' + n + (n > 1 ? ' (if any)' : ''));
        s.repeat.f.forEach(function (f) { addField_(form, s.repeat.name + ' ' + n + ': ' + f[0], f[1], f[2]); });
      }
    }
  });
  Logger.log('Fill in: ' + form.getPublishedUrl());
  Logger.log('Edit: ' + form.getEditUrl());
}
