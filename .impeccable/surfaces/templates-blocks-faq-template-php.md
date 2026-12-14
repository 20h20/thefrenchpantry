---
version: 1
slug: "templates-blocks-faq-template-php"
primary_target: "templates/blocks/faq/template.php"
related_targets: ["templates/blocks/faq/style.scss"]
---

# FAQ page (acf/faq block)

Scope: new `acf/faq` block placed on a dedicated FAQ page. Visitor mode: Read.
Audience/job: meal prep, private chef and holiday customers looking for a practical answer (ordering, delivery, allergies, booking) before contacting.
Content: all published `faq` posts (question = title, answer = content), grouped by `faq_category`.
Constraints: established world (DESIGN.md), client-edited content, English copy, no shadows, Barbaro uppercase headings.
User decisions: category filter as pill chips above a single centred column; instant client-side search; "didn't find your answer" contact link at the foot and in the empty state.

## Direction contract

THESIS: The FAQ reads like the back page of the pantry's menu: one calm column of questions sorted under Barbaro category heads. It refuses the default help-centre grid of icon cards.
OWN-WORLD: Cream page, navy ink, Barbaro uppercase category heads followed by a thin butter-yellow rule running to the column edge; navy-ringed pill chips that fill navy with yellow text when active; the accordion's ringed "+" turning to a navy disc; one hand-drawn apple illustration on the top corner.
STORY: The visitor scans categories or types a word, sees matching questions narrow instantly with the term marked, opens one answer, and if nothing fits, is handed straight to the contact form.
FIRST VIEWPORT: Centred Barbaro title and short intro; directly below, a full-width white search field (3.75rem) with a navy magnifier; under it the chip row (All + categories, horizontally scrollable on mobile) and a live result count; then the first category head and its first questions.
FORM: Read-mode reference list, single column with chip filters (user-chosen structure, option 2 of 2; no concept-seed roll: precise, user-specified request).
FINISH: unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance
