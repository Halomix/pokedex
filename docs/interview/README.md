# Interview materials

Which interview to use, and how. The plan behind this is in [Interview kits](../planning/interview-kits.md).

## Which kit

| Situation | Kit | Form | Time |
|---|---|---|---|
| One researcher runs the lab for their own research (Majumder, Cassone, Charette, Mumin) | **A. Researcher and lab** | [Fill in](kit-a-researcher-and-lab.html) · [Print](kit-a-researcher-and-lab-printable.pdf) | About 60 min plus photo walk |
| A manager or office runs a space many people use (Micro-Analytical Facility, observatory, recital hall) | **B. Facility** | [Facility form](facility-interview.html) · [Print](facility-interview-printable.pdf), plus the [person add-on](kit-b-facility-user.html) · [Print](kit-b-facility-user-printable.pdf) for each user who wants a profile | 45 min, plus 10 per person |
| A researcher with no space of their own | **C. Researcher** | [Fill in](researcher-interview.html) · [Print](researcher-interview-printable.pdf) | 30–40 min |
| Tier 2 and 3 spaces | **D. Quick check** | [Fill in](kit-d-quick-check.html) · [Print](kit-d-quick-check-printable.pdf), or the email below | 15 min |

Researcher-led Tier 2 labs (Mycology, Archaeological Residue): Kit C for the researcher and Kit D for the lab, on the same visit.

**Every visit:** a [prep sheet](prep/TEMPLATE.md) filled in beforehand, and the space's [visit sheet](../visit-sheets/) for the equipment walk.

## On a laptop, tablet or phone

Open the form's `.html` file in any browser (download it first if you're viewing it on GitHub). Answers save in that browser as you type, so you can close it and come back. It works without internet once open. When you finish, press **Copy answers** and paste them into the Interview Notes artifact or an email. **New interview** clears the form for the next person.

Answers stay on that one device and in that one browser. Copy them out before switching devices or clearing the browser.

## On paper

Print the `-printable.pdf`: the same questions with ruled lines for handwriting. Printing a form you've filled in on a device prints your answers instead of the blank lines, which makes a tidy record to hand over.

## Quick check by email

> Subject: Is [space name] still on campus? Five quick questions
>
> Hi [name],
>
> We're putting together a public guide to research spaces and equipment at Brandon University, and [space name] is on our list. Could you answer these five questions? A line each is plenty.
>
> 1. Is it still here and working?
> 2. What do you call the space, and which department runs it?
> 3. Who should visitors contact (name, title, email)?
> 4. Can people from outside BU use it? If so, how: fee for service, collaboration, booking, teaching only, or display only?
> 5. May we show the room number on the public site, or just the space's name?
>
> If you have a photo of the space in use, we'd love it. Nothing goes public until you've seen and approved it.
>
> Thanks,
> [your name]

## Editing the forms

All five forms are made by `pipeline/interview_forms.py` from the questions in `pipeline/interview_kits.json`. Change a question there, then run:

```bash
python pipeline/interview_forms.py --pdf
```

That rebuilds every form and its printable PDF, so the screen and paper versions never drift apart. Don't edit the `.html` files by hand. Keep each form's `save_key`, or answers already saved in someone's browser won't load.
