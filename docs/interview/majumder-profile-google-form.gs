/**
 * Builds a Google Form: "Profile interview: Dr. Mousumi Majumder".
 * How to use: go to https://script.google.com, click New project, delete what's there,
 * paste this whole file, click Save, then Run. Allow access when Google asks.
 * The links to the new form appear in the Execution log at the bottom.
 */
function buildMajumderProfileForm() {
  var form = FormApp.create('Profile interview: Dr. Mousumi Majumder');
  form.setDescription("Her researcher profile page, draft built from public BU sources (Dec 2026). Go through it with her: confirm or correct what we have, fill the gaps, get permissions, then take the photos. About 45 minutes plus the photo walk. If time is short, do sections 1 to 5 and send the rest by email.");
  form.setProgressBar(true);
  form.setCollectEmail(false);
  form.setAllowResponseEdits(true);
  var CONFIRM = ["Correct","Change it","Leave it off"];
  function confirm(title, current, help) {
    form.addMultipleChoiceItem().setTitle(title)
      .setHelpText('We currently say: ' + current + (help ? '\n\n' + help : ''))
      .setChoiceValues(CONFIRM);
    form.addParagraphTextItem().setTitle(title + ': what it should say')
      .setHelpText('Only if she chose "Change it".');
  }

  // Interview details
  form.addSectionHeaderItem().setTitle("Interview details").setHelpText("Who, when and where.");
  form.addTextItem().setTitle("Date");
  form.addTextItem().setTitle("Interviewed by");
  form.addTextItem().setTitle("Anyone else in the room");

  // 1. Check what we have
  form.addPageBreakItem().setTitle("1. Check what we have").setHelpText("Read each one out. She says it is correct, gives the change, or asks to leave it off.");
  confirm("Name and how she wants it shown", "Dr. Mousumi Majumder, PhD", "");
  confirm("Intro line (first person, on her directory card)", "I study how breast cancer cells grow, spread and survive treatment, and whether a simple blood test could one day help find the disease earlier.", "");
  confirm("Position", "Professor, Department of Biology", "");
  form.addTextItem().setTitle("Year she became full Professor").setHelpText("Not published. We only know she was Associate Professor by April 2023.");
  confirm("Research chair", "Tier 2 Canada Research Chair in Genotoxicology, renewed June 2026 to May 2031 ($500,000 from CIHR).", "");
  confirm("First Chair term", "Announced December 2020, $600,000 over five years.", "Also ask: which agency funded the first term (CIHR, NSERC or SSHRC), and the exact start date.");
  confirm("Joined BU", "2016, as Assistant Professor, Department of Biology", "");
  confirm("PhD", "PhD in Cancer Genetics and Epidemiology, completed in India.", "Ask for the university and the year.");
  confirm("Postdoc", "Western University, London, Ontario, from 2009, in the breast cancer lab of Dr. Peeyush Lala (Anatomy and Cell Biology).", "Ask for the end year.");
  confirm("\"About\" paragraphs", "Professor in Biology, Tier 2 CRC in Genotoxicology. Founded the Breast Cancer Cell & Molecular Research Laboratory, where her team studies how breast cancer cells grow, spread and survive treatment.\nJoined BU in 2016 after a postdoc at Western in a breast cancer lab. PhD in India in cancer genetics and epidemiology. Students join her lab from second-year undergrad to master's level.", "");
  confirm("Research topics shown on the page", "MicroRNA · Breast cancer biomarkers · Chemotherapy resistance · Tumour microenvironment · Genotoxicology", "");
  confirm("Research theme 1: Finding it earlier", "Two microRNAs, miR-526b and miR-655, are high in breast tumours and help them grow and spread. The team is testing whether measuring them in blood could point to breast cancer early. Blood samples from CancerCare Manitoba and the London Regional Cancer Program.", "");
  confirm("Samples analysed so far", "About 300 of around 3,000 needed to fully validate (as of November 2025). Not yet a clinical test.", "Ask for today's number.");
  confirm("Research theme 2: Treating it better when it comes back", "About 30% of triple-negative breast cancers become resistant to chemotherapy. First Chair term: showed the two microRNAs' effects can be blocked by targeting COX-2/EP4. 2026 to 2031: how the microRNAs help cells survive doxorubicin, whether doxorubicin plus a COX-2/EP4 blocker works better, and whether blood markers can predict who won't respond.", "");
  confirm("Her three quotes (from BU News and the Brandon Sun)", "1. \"Our goal isn't to replace mammograms but to support them…\"\n2. \"MicroRNAs are small in size, but they are master regulators of cancer…\"\n3. \"Too many patients do well at first and then find that the cancer has returned…\"", "OK to use all three? Any she would rather swap?");
  confirm("Funders listed", "CIHR (Chair renewal $500,000) · NSERC Discovery Grant ($195,000 over 5 years) · CFI John R. Evans Leaders Fund ($457,197) · Research Manitoba (matched $457,197, plus master's studentships) · Butler Family Foundation ($25,000 a year) · Waves of Hope dragon boat team (Hope In Our Backyard campaign)", "");
  confirm("Milestones", "2016 joins BU\nDec 2020 first Canada Research Chair, $600,000\nApr 2021 more than $1.2 million for the lab\nOct 2023 lab grand opening, Brodie Science Centre\nOct 2025 recognized in the Manitoba Legislature\nJan 2026 NSERC Discovery Grant, $195,000\nOct 2026 Chair renewed through 2031", "");
  confirm("Partners listed", "CancerCare Manitoba · London Regional Cancer Program and London Tumor Bank · Western University · BU Chemistry (mass spectrometry) · BU Biology (zebrafish model) · Waves of Hope dragon boat team", "");
  confirm("Six selected publications (2021 to 2026)", "2026 Cancer Informatics, miR-526b metabolic biomarkers\n2025 Scientific Reports, miR-526b/655 and doxorubicin\n2025 Molecular Biology Reports, miR-526b and glucose metabolism\n2024 Breast Cancer: Targets and Therapy, YWHAB\n2023 Heliyon, secretome analysis\n2021 Cancers, blood biomarkers", "Happy with these six? Any she would rather feature?");

  // 2. Contact and reach
  form.addPageBreakItem().setTitle("2. Contact and reach").setHelpText("How people get in touch with her, and for what.");
  confirm("Public email", "majumderm@brandonu.ca", "She already agreed to this on the lab page. She hides contact details on BU People, so double-check it is fine on the profile too.");
  form.addMultipleChoiceItem().setTitle("Phone").setHelpText("Two different numbers appear online. Which is right?").setChoiceValues(["Don't show a phone","Show this number:"]).showOtherOption(true);
  form.addCheckboxItem().setTitle("Best way for outsiders to reach her").setChoiceValues(["Her email","A lab inbox","Through BU Research Services","Other"]).showOtherOption(true);
  form.addTextItem().setTitle("Typical reply time");
  form.addCheckboxItem().setTitle("What she is open to (the \"Available for\" tags)").setChoiceValues(["Public inquiries","Media inquiries","Collaboration","Student supervision","Speaking at events","Industry contracts"]).showOtherOption(true);

  // 3. Media
  form.addPageBreakItem().setTitle("3. Media").setHelpText("Fills the media formats on her profile.");
  form.addMultipleChoiceItem().setTitle("Happy to do media interviews?").setChoiceValues(["Yes","Only through BU Communications","No"]).showOtherOption(true);
  form.addCheckboxItem().setTitle("Which kinds?").setChoiceValues(["TV","Radio","Print or online","Podcast","Live (not pre-recorded)"]).showOtherOption(true);
  form.addTextItem().setTitle("Who handles media requests?").setHelpText("Page currently says \"through BU Research Services (route to be confirmed)\".");
  form.addParagraphTextItem().setTitle("Topics she is happy to talk about");

  // 4. Working with her
  form.addPageBreakItem().setTitle("4. Working with her").setHelpText("Fills the gold \"Work with Dr. Majumder\" band.");
  form.addCheckboxItem().setTitle("What can people outside BU actually work with her on?").setChoiceValues(["RNA or microRNA work for partners","Blood-plasma biomarker testing","Cell-culture assays","Bioinformatics analysis","Shared equipment","Contract research","Student projects for companies or community groups"]).showOtherOption(true);
  form.addCheckboxItem().setTitle("Partners she wants more of").setChoiceValues(["Clinical sites","Biobanks","Industry","Other labs","Funders","Community groups"]).showOtherOption(true);
  form.addParagraphTextItem().setTitle("The blood test, in her words: where is it now?").setHelpText("What would a clinic or company need to do to join the validation work?");
  form.addTextItem().setTitle("Any patents or patent applications?");
  form.addParagraphTextItem().setTitle("Openings for students and postdocs right now").setHelpText("Her site lists a master's student and a postdoc. Still open?");
  confirm("Giving: is \"BrandonU.ca/Give, choose BU Breast Cancer Cell & Molecular Research Laboratory\" still right?", "Give at BrandonU.ca/Give and choose \"BU Breast Cancer Cell & Molecular Research Laboratory\", or contact BU's Office of Advancement & Alumni Affairs.", "");

  // 5. In her own words
  form.addPageBreakItem().setTitle("5. In her own words").setHelpText("Write down her exact words where you can.");
  form.addParagraphTextItem().setTitle("Why breast cancer, and why Brandon?").setHelpText("One or two sentences.");
  form.addParagraphTextItem().setTitle("What would she tell a student thinking about joining her lab?");
  form.addParagraphTextItem().setTitle("What is she proudest of from the last five years?");
  form.addParagraphTextItem().setTitle("Her research in one sentence for someone with no science background");

  // 6. Links
  form.addPageBreakItem().setTitle("6. Links").setHelpText("Leave blank if she has none.");
  form.addTextItem().setTitle("ORCID");
  confirm("Google Scholar", "https://scholar.google.ca/citations?user=sZfwjU4AAAAJ", "");
  confirm("Lab website", "https://people.brandonu.ca/majumderm/", "");
  form.addTextItem().setTitle("LinkedIn");
  form.addTextItem().setTitle("ResearchGate");
  form.addTextItem().setTitle("Lab Instagram or other social media");

  // 7. Things to verify
  form.addPageBreakItem().setTitle("7. Things to verify").setHelpText("On her own site but not confirmed elsewhere, so not on our page yet.");
  form.addMultipleChoiceItem().setTitle("YWCA Westman Women of Distinction (2025): winner or nominee?").setChoiceValues(["Winner","Nominee","Leave it off"]).showOtherOption(true);
  form.addMultipleChoiceItem().setTitle("2020 Senate Research Excellence award").setChoiceValues(["Confirmed, add it","Leave it off"]).showOtherOption(true);
  form.addTextItem().setTitle("The unnamed Vancouver foundation grant: can we name it?");
  form.addTextItem().setTitle("Waves of Hope campaign goal: which figure is current?");
  form.addTextItem().setTitle("Total trainees supervised");
  form.addParagraphTextItem().setTitle("Student-led papers she would like counted");
  form.addParagraphTextItem().setTitle("Any other awards or honours to add");

  // 8. Listing and permissions
  form.addPageBreakItem().setTitle("8. Listing and permissions").setHelpText("Needed before the profile goes public. Tick only what she clearly agrees to.");
  form.addCheckboxItem().setTitle("She agrees to").setChoiceValues(["Her profile being public on the site","Being listed in the People directory","Being listed in BU's Research Experts directory (now hidden)","Being listed for media requests","Being listed for collaboration","Using the 5 current photos (portrait, lab coat, ribbon cutting, plaque, group photo)","Naming the photo credits (write them below)","Showing everyone in the group photo (each person agreed)","Naming her lab manager","Featuring student stories (write which below)"]).showOtherOption(true);
  form.addParagraphTextItem().setTitle("Photo credits, names, and anything she said no to");

  // 9. Photos to take
  form.addPageBreakItem().setTitle("9. Photos to take").setHelpText("Show her at work, never an empty room for the main shot. Landscape, wide and close of each. Name files majumder-mousumi-headshot.jpg, majumder-mousumi-action-1.jpg and so on.");
  form.addCheckboxItem().setTitle("Shots taken").setChoiceValues(["New portrait at the bench (high resolution)","Headshot, plain background","Her working at the cell-culture hood","Her with a trainee at an instrument","Team group shot (everyone agreed)","Lab entrance or plaque wall (no room number)","Waves of Hope plaque"]).showOtherOption(true);
  form.addCheckboxItem().setTitle("Checked each shot has none of these").setChoiceValues(["Room numbers or door signs","Screens showing data","Sample labels","Anyone who hasn't agreed"]).showOtherOption(true);
  form.addMultipleChoiceItem().setTitle("Original of the October 2026 renewal portrait").setChoiceValues(["Asked the BU photographer","She has it and will send it","Not available"]).showOtherOption(true);
  form.addParagraphTextItem().setTitle("Photo notes (file names, who is in each, credit)");

  // 10. Wrap-up
  form.addPageBreakItem().setTitle("10. Wrap-up");
  form.addParagraphTextItem().setTitle("What she will send us after the interview");
  form.addMultipleChoiceItem().setTitle("She wants to see the page again before it goes public").setChoiceValues(["Yes, send the updated draft","No, go ahead"]).showOtherOption(true);
  form.addParagraphTextItem().setTitle("Anything else");

  Logger.log('Fill it in (open this on your laptop): ' + form.getPublishedUrl());
  Logger.log('Edit the form: ' + form.getEditUrl());
}
