// function showSection(btn) {
//     clearState();
//     document.querySelectorAll('.nav-item-lms').forEach(b => b.classList.remove('active'));

//     btn.classList.add('active');

//     document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));

//     const target = document.getElementById('section-' + btn.dataset.section);
//     if (target) target.classList.add('active');

// }

//Show section

function showSection(btn) {
  const target = btn.dataset.section;
  console.log("target:", target);
  console.log("section found:", document.getElementById("section-" + target));


  // nav highlight: only touch nav buttons
  document.querySelectorAll(".nav-item-lms").forEach((b) => {
    b.classList.toggle("active", b.dataset.section === target);
  });

  // switch visible section
  document
    .querySelectorAll(".section")
    .forEach((s) => s.classList.remove("active"));

  const section = document.getElementById("section-" + target);
  if (section) section.classList.add("active");
  console.log("section:", section);
  console.log("parent section:", section?.parentElement?.closest(".section"));
  console.log("display:", section && getComputedStyle(section).display);
}

function closeOffcanvas() {
  const el = document.getElementById("mobileSidebar");

  if (!el) return;

  const oc = bootstrap.Offcanvas.getInstance(el);
  if (oc) oc.hide();
}

const collapseElementList = document.querySelectorAll(".collapse");
const collapseList = [...collapseElementList].map(
  (collapseEl) => new bootstrap.Collapse(collapseEl),
);

const bsCollapse = new bootstrap.Collapse("#myCollapse", {
  toggle: false,
});



