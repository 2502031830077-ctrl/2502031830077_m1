// ============================================
// Footer year
// ============================================
document.getElementById('year').textContent = new Date().getFullYear();

// ============================================
// Hero name erase & retype animation (on load & when returning to top)
// ============================================
const heroNameEl = document.getElementById('heroName');
const HERO_NAME_TEXT = 'Rajan Parmar';
let nameAnimTimer = null;
let hasScrolledDown = false;

function runNameEraseAndRetype() {
  if (!heroNameEl) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    heroNameEl.textContent = HERO_NAME_TEXT;
    return;
  }

  clearTimeout(nameAnimTimer);
  let current = heroNameEl.textContent || HERO_NAME_TEXT;
  let phase = current.length > 0 ? 'erase' : 'type';
  let index = current.length;

  function step() {
    if (phase === 'erase') {
      if (index > 0) {
        index -= 1;
        heroNameEl.textContent = HERO_NAME_TEXT.slice(0, index);
        nameAnimTimer = setTimeout(step, 45);
      } else {
        phase = 'type';
        nameAnimTimer = setTimeout(step, 180);
      }
    } else {
      if (index < HERO_NAME_TEXT.length) {
        index += 1;
        heroNameEl.textContent = HERO_NAME_TEXT.slice(0, index);
        nameAnimTimer = setTimeout(step, 75);
      }
    }
  }

  step();
}

// Run once shortly after load, and re-run whenever user scrolls back up to top
setTimeout(runNameEraseAndRetype, 650);

window.addEventListener('scroll', () => {
  if (window.scrollY > 260) {
    hasScrolledDown = true;
  } else if (hasScrolledDown && window.scrollY <= 90) {
    hasScrolledDown = false;
    runNameEraseAndRetype();
  }
}, { passive: true });

// ============================================
// Toast helper
// ============================================
const toastEl = document.getElementById('toast');
let toastTimer = null;

function showToast(message) {
  if (!toastEl) return;
  toastEl.textContent = message;
  toastEl.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => toastEl.classList.remove('show'), 2600);
}

// ============================================
// Theme toggle (dark / light, remembered in localStorage)
// ============================================
const root = document.documentElement;
const themeToggle = document.getElementById('themeToggle');
const themeColorMeta = document.querySelector('meta[name="theme-color"]');

function applyTheme(theme) {
  root.setAttribute('data-theme', theme);
  themeToggle.setAttribute('aria-label', theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme');
  if (themeColorMeta) themeColorMeta.setAttribute('content', theme === 'dark' ? '#090B10' : '#F8F9FC');
}

applyTheme(root.getAttribute('data-theme') === 'light' ? 'light' : 'dark');

themeToggle.addEventListener('click', () => {
  const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
  root.classList.add('theme-anim');
  applyTheme(next);
  try { localStorage.setItem('theme', next); } catch (e) { /* storage unavailable */ }
  setTimeout(() => root.classList.remove('theme-anim'), 350);
});

// ============================================
// Mobile menu toggle
// ============================================
const menuToggle = document.getElementById('menuToggle');
const mobileTabs = document.getElementById('mobileTabs');

menuToggle.addEventListener('click', () => {
  const isOpen = mobileTabs.classList.toggle('open');
  menuToggle.classList.toggle('is-open', isOpen);
  menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
});

mobileTabs.querySelectorAll('a').forEach(link => {
  link.addEventListener('click', () => {
    mobileTabs.classList.remove('open');
    menuToggle.classList.remove('is-open');
    menuToggle.setAttribute('aria-expanded', 'false');
  });
});

// ============================================
// Scroll progress bar & floating back-to-top
// ============================================
const scrollProgress = document.getElementById('scrollProgress');
const fabTop = document.getElementById('fabTop');

function updateScrollUI() {
  const scrollTop = window.scrollY;
  if (scrollProgress) {
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    const pct = docHeight > 0 ? Math.min(100, Math.max(0, (scrollTop / docHeight) * 100)) : 0;
    scrollProgress.style.width = `${pct}%`;
  }
  if (fabTop) {
    fabTop.classList.toggle('visible', scrollTop > 360);
  }
}

window.addEventListener('scroll', updateScrollUI, { passive: true });
updateScrollUI();

if (fabTop) {
  fabTop.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
}

// ============================================
// Scroll-spy: highlight active tab based on section in view
// ============================================
const sections = document.querySelectorAll('main section[id]');
const allTabs = document.querySelectorAll('.tab[data-target]');

const spyObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      const id = entry.target.getAttribute('id');
      allTabs.forEach(tab => {
        tab.classList.toggle('active', tab.dataset.target === id);
      });
    }
  });
}, { rootMargin: '-40% 0px -50% 0px', threshold: 0 });

sections.forEach(section => spyObserver.observe(section));

// ============================================
// Scroll reveal for cards
// ============================================
const revealTargets = document.querySelectorAll(
  '.skill-card, .timeline-item, .project-card, .strength-card, .edu-card, .contact-card'
);

revealTargets.forEach((el, idx) => {
  el.classList.add('reveal');
  el.style.transitionDelay = `${(idx % 4) * 60}ms`;
});

const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('in-view');
      revealObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.12 });

revealTargets.forEach(el => revealObserver.observe(el));

// ============================================
// Pointer spotlight glow on cards
// ============================================
document.querySelectorAll('.skill-card, .project-card').forEach(card => {
  card.addEventListener('pointermove', (e) => {
    const rect = card.getBoundingClientRect();
    card.style.setProperty('--mx', `${e.clientX - rect.left}px`);
    card.style.setProperty('--my', `${e.clientY - rect.top}px`);
  });
});

// ============================================
// Interactive terminal tabs
// ============================================
const terminalBody = document.getElementById('terminalBody');
const termTabs = document.querySelectorAll('.term-tab');

const terminalCommands = {
  whoami: `<span class="t-prompt">rajan@dev</span><span class="t-sep">:~$</span> whoami

<span class="t-key">name</span>      <span class="t-str">"Parmar Rajan"</span>
<span class="t-key">role</span>      <span class="t-str">"Backend Developer (Trainee)"</span>
<span class="t-key">stack</span>     [<span class="t-str">"PHP"</span>, <span class="t-str">"MySQL"</span>, <span class="t-str">"JavaScript"</span>]
<span class="t-key">status</span>    <span class="t-str">"open to internships &amp; junior roles"</span>
<span class="t-key">learning</span>  <span class="t-bool">true</span>

<span class="t-prompt">rajan@dev</span><span class="t-sep">:~$</span> <span class="t-blink">_</span>`,

  stack: `<span class="t-prompt">rajan@dev</span><span class="t-sep">:~$</span> cat stack.json

<span class="t-key">backend</span>   [<span class="t-str">"PHP"</span>, <span class="t-str">"REST-style routing"</span>, <span class="t-str">"Auth"</span>, <span class="t-str">"CRUD"</span>]
<span class="t-key">database</span>  [<span class="t-str">"MySQL"</span>, <span class="t-str">"SQLite"</span>]
<span class="t-key">frontend</span>  [<span class="t-str">"HTML5"</span>, <span class="t-str">"CSS3"</span>, <span class="t-str">"JavaScript"</span>]
<span class="t-key">tools</span>     [<span class="t-str">"Git"</span>, <span class="t-str">"GitHub"</span>, <span class="t-str">"VS Code"</span>, <span class="t-str">"XAMPP"</span>]

<span class="t-prompt">rajan@dev</span><span class="t-sep">:~$</span> <span class="t-blink">_</span>`,

  hire: `<span class="t-prompt">rajan@dev</span><span class="t-sep">:~$</span> ./hire-me.sh

<span class="t-key">location</span>  <span class="t-str">"Ahmedabad, Gujarat"</span>
<span class="t-key">email</span>     <span class="t-str">"rajanparmar609@gmail.com"</span>
<span class="t-key">resume</span>    <span class="t-str">"Rajan_Parmar_Resume.pdf"</span>
<span class="t-key">ready</span>     <span class="t-bool">true</span>

<span class="t-prompt">rajan@dev</span><span class="t-sep">:~$</span> <span class="t-blink">_</span>`
};

termTabs.forEach(tab => {
  tab.addEventListener('click', () => {
    const cmd = tab.dataset.cmd;
    if (!terminalBody || !terminalCommands[cmd]) return;
    termTabs.forEach(t => {
      const isActive = t === tab;
      t.classList.toggle('active', isActive);
      t.setAttribute('aria-selected', isActive ? 'true' : 'false');
    });
    terminalBody.innerHTML = `<code>${terminalCommands[cmd]}</code>`;
  });
});

// ============================================
// Project category filter
// ============================================
const filterBtns = document.querySelectorAll('.filter-btn');
const projectCards = document.querySelectorAll('.project-card');

filterBtns.forEach(btn => {
  btn.addEventListener('click', () => {
    const filter = btn.dataset.filter;
    filterBtns.forEach(b => b.classList.toggle('active', b === btn));

    projectCards.forEach(card => {
      const match = filter === 'all' || card.dataset.category === filter;
      card.classList.toggle('is-hidden', !match);
      if (match) card.classList.add('in-view');
    });
  });
});

// ============================================
// Hire me / Resume PDF modal
// ============================================
const resumeModal = document.getElementById('resumeModal');
const resumeFrame = document.getElementById('resumeFrame');
const closeResumeBtn = document.getElementById('closeResumeModal');
const resumeTriggers = document.querySelectorAll('[data-open-resume]');
let lastFocusedElement = null;

function openResumeModal() {
  if (!resumeModal || !resumeFrame) return;
  lastFocusedElement = document.activeElement;
  if (!resumeFrame.getAttribute('src')) {
    resumeFrame.setAttribute('src', 'Rajan_Parmar_Resume.pdf#toolbar=1');
  }
  resumeModal.hidden = false;
  document.body.style.overflow = 'hidden';
  if (closeResumeBtn) closeResumeBtn.focus();
}

function closeResumeModal() {
  if (!resumeModal) return;
  resumeModal.hidden = true;
  document.body.style.overflow = '';
  if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
    lastFocusedElement.focus();
  }
}

resumeTriggers.forEach(trigger => {
  trigger.addEventListener('click', (e) => {
    // Allow ctrl/cmd/shift/middle click to open the PDF directly in a new tab
    if (e.ctrlKey || e.metaKey || e.shiftKey || e.button === 1) return;
    e.preventDefault();
    openResumeModal();
  });
});

if (closeResumeBtn) {
  closeResumeBtn.addEventListener('click', closeResumeModal);
}

if (resumeModal) {
  resumeModal.addEventListener('click', (e) => {
    if (e.target === resumeModal) closeResumeModal();
  });
}

document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && resumeModal && !resumeModal.hidden) {
    closeResumeModal();
  }
});

// ============================================
// Copy email button
// ============================================
const copyEmailBtn = document.getElementById('copyEmailBtn');

if (copyEmailBtn) {
  copyEmailBtn.addEventListener('click', async () => {
    const email = copyEmailBtn.dataset.copy;
    if (!email) return;
    try {
      await navigator.clipboard.writeText(email);
      copyEmailBtn.textContent = 'Copied!';
      showToast('Email copied to clipboard');
      setTimeout(() => { copyEmailBtn.textContent = 'Copy'; }, 1800);
    } catch (err) {
      showToast('Could not copy — email: ' + email);
    }
  });
}

// ============================================
// Contact form — submits to Formspree, no page reload
// ============================================
const contactForm = document.getElementById('contactForm');
const formNote = document.getElementById('formNote');
const formSubmitBtn = contactForm.querySelector('button[type="submit"]');
const formSubmitLabel = formSubmitBtn.textContent;

contactForm.addEventListener('submit', async (e) => {
  e.preventDefault();

  const name = contactForm.elements['name'].value.trim();
  const firstName = name ? ', ' + name.split(' ')[0] : '';

  formSubmitBtn.disabled = true;
  formSubmitBtn.textContent = 'Sending…';
  formNote.style.color = '';
  formNote.textContent = 'Sending your message…';

  try {
    const response = await fetch(contactForm.action, {
      method: 'POST',
      body: new FormData(contactForm),
      headers: { 'Accept': 'application/json' },
    });

    if (response.ok) {
      formNote.style.color = '';
      formNote.textContent = `Thanks${firstName} — your message is on its way. I'll get back to you soon.`;
      showToast('Message sent successfully!');
      contactForm.reset();
    } else {
      const data = await response.json().catch(() => null);
      const message = data && data.errors
        ? data.errors.map(err => err.message).join(', ')
        : 'Something went wrong sending that. Please try again or email me directly.';
      formNote.style.color = 'var(--error)';
      formNote.textContent = message;
    }
  } catch (err) {
    formNote.style.color = 'var(--error)';
    formNote.textContent = 'Network error — please email rajanparmar609@gmail.com directly.';
  } finally {
    formSubmitBtn.disabled = false;
    formSubmitBtn.textContent = formSubmitLabel;
  }
});
